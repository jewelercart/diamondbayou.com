(function (window, $) {
    'use strict';
    if (!$) return;

    var pending = {};
    var timer = null;
    var saving = false;
    var base = window.base_url || '/';

    function number(value, fallback) {
        var result = Number(String(value).replace(/[$,\s]/g, ''));
        return isFinite(result) ? result : fallback;
    }

    function clamp(value, min, max) {
        return Math.max(min, Math.min(max, value));
    }

    function queue(keys, values) {
        pending[keys[0]] = values[0];
        pending[keys[1]] = values[1];
        clearTimeout(timer);
        timer = setTimeout(flush, 250);
    }

    function flush() {
        if (saving) return;
        var values = pending;
        pending = {};
        var keys = Object.keys(values);
        if (!keys.length) return;
        saving = true;
        var request = $.Deferred().resolve().promise();
        keys.forEach(function (key) {
            request = request.then(function () {
                return $.post(base + 'site/setsession/' + encodeURIComponent(key) + '/' + encodeURIComponent(values[key]));
            });
        });
        request.always(function () {
            saving = false;
            if (Object.keys(pending).length) {
                flush();
            } else if (request.state() === 'resolved') {
                $('#searchresult').flexReload();
            } else {
                $('#three-stone-filter-error').text('Could not update filters. Please try again.').show();
            }
        });
    }

    function create(config) {
        var host = document.getElementById(config.id);
        if (!host) return;
        var lowText = config.inputs && document.getElementById(config.inputs[0]);
        var highText = config.inputs && document.getElementById(config.inputs[1]);
        var initialLow = lowText ? number(lowText.value, config.min) : number($('#' + config.keys[0]).val(), config.min);
        var initialHigh = highText ? number(highText.value, config.max) : number($('#' + config.keys[1]).val(), config.max);
        var selected = [clamp(initialLow, config.min, config.max), clamp(initialHigh, config.min, config.max)];
        if (selected[0] > selected[1]) selected[1] = selected[0];

        host.className = 'three-stone-range';
        host.innerHTML = '';
        var fill = document.createElement('span');
        fill.className = 'three-stone-range-fill';
        host.appendChild(fill);

        var handles = [0, 1].map(function (index) {
            var input = document.createElement('input');
            input.type = 'range';
            input.min = '0';
            input.max = '1000';
            input.step = '1';
            input.className = 'three-stone-range-handle three-stone-range-' + (index ? 'high' : 'low');
            input.setAttribute('aria-label', config.label + ' ' + (index ? 'maximum' : 'minimum'));
            host.appendChild(input);
            return input;
        });

        function position(value) {
            var fraction = config.logarithmic
                ? Math.log(value / config.min) / Math.log(config.max / config.min)
                : (value - config.min) / (config.max - config.min);
            return clamp(Math.round(fraction * 1000), 0, 1000);
        }

        function value(positionValue) {
            var fraction = number(positionValue, 0) / 1000;
            var raw = config.logarithmic
                ? config.min * Math.pow(config.max / config.min, fraction)
                : config.min + (config.max - config.min) * fraction;
            var precision = config.decimals === undefined ? 0 : config.decimals;
            return Number(raw.toFixed(precision));
        }

        function paint() {
            var start = position(selected[0]);
            var end = position(selected[1]);
            handles[0].value = start;
            handles[1].value = end;
            fill.style.left = (start / 10) + '%';
            fill.style.width = ((end - start) / 10) + '%';
            $('#' + config.keys[0]).val(selected[0]);
            $('#' + config.keys[1]).val(selected[1]);
            if (lowText) lowText.value = config.format ? config.format(selected[0]) : selected[0];
            if (highText) highText.value = config.format ? config.format(selected[1]) : selected[1];
            handles[0].style.zIndex = start > 900 ? '5' : '3';
            handles[1].style.zIndex = start > 900 ? '4' : '5';
        }

        handles.forEach(function (input, index) {
            input.addEventListener('input', function () {
                var next = value(input.value);
                selected[index] = index ? Math.max(next, selected[0]) : Math.min(next, selected[1]);
                paint();
            });
            input.addEventListener('change', function () { queue(config.keys, selected); });
        });

        if (config.logarithmic) {
            var dragging = null;
            function dragTo(event) {
                var rect = host.getBoundingClientRect();
                var usableWidth = Math.max(1, rect.width - 18);
                var step = clamp(Math.round((event.clientX - rect.left - 9) / usableWidth * 1000), 0, 1000);
                var next = value(step);
                selected[dragging] = dragging ? Math.max(next, selected[0]) : Math.min(next, selected[1]);
                paint();
            }
            host.addEventListener('pointerdown', function (event) {
                if (event.button !== 0 && event.pointerType !== 'touch') return;
                var rect = host.getBoundingClientRect();
                var step = clamp(Math.round((event.clientX - rect.left - 9) / Math.max(1, rect.width - 18) * 1000), 0, 1000);
                dragging = Math.abs(step - position(selected[0])) <= Math.abs(step - position(selected[1])) ? 0 : 1;
                event.preventDefault();
                host.setPointerCapture(event.pointerId);
                dragTo(event);
            });
            host.addEventListener('pointermove', function (event) {
                if (dragging === null) return;
                event.preventDefault();
                dragTo(event);
            });
            function endDrag(event) {
                if (dragging === null) return;
                event.preventDefault();
                dragTo(event);
                dragging = null;
                queue(config.keys, selected);
            }
            host.addEventListener('pointerup', endDrag);
            host.addEventListener('pointercancel', endDrag);
        }

        [lowText, highText].forEach(function (input, index) {
            if (!input) return;
            $(input).on('change blur', function () {
                var parsed = number(input.value, selected[index]);
                var limit = index ? selected[0] : selected[1];
                selected[index] = index ? clamp(parsed, limit, config.max) : clamp(parsed, config.min, limit);
                if (config.decimals !== undefined) selected[index] = Number(selected[index].toFixed(config.decimals));
                else selected[index] = Math.round(selected[index]);
                paint();
                queue(config.keys, selected);
            }).on('keydown', function (event) {
                if (event.key === 'Enter') { event.preventDefault(); input.blur(); }
            });
        });

        paint();
    }

    $(function () {
        create({id:'pricesv_slder',label:'Price',keys:['searchminprice','searchmaxprice'],inputs:['searchminprice','searchmaxprice'],min:150,max:1000000,logarithmic:true,format:function (n) { return '$' + n.toLocaleString('en-US'); }});
        if (window.threeStoneCenterRange) {
            var fixed = window.threeStoneCenterRange;
            $('#caratmin').val(fixed.min).prop('readOnly', true);
            $('#caratmax').val(fixed.max).prop('readOnly', true);
            $('#carat_vslider').text('Center diamonds: ' + Number(fixed.min).toFixed(2) + '–' + Number(fixed.max).toFixed(2) + ' ct').attr('aria-label', 'Required center diamond weight');
        } else {
            create({id:'carat_vslider',label:'Carat',keys:['caratmin','caratmax'],inputs:['caratmin','caratmax'],min:1,max:15,decimals:2,logarithmic:true});
        }
        create({id:'cutv_slider',label:'Cut',keys:['cutmin','cutmax'],min:0,max:3});
        create({id:'colrs_slider',label:'Color',keys:['colormin','colormax'],min:0,max:8});
        create({id:'sliders',label:'Clarity',keys:['claritymin','claritymax'],min:0,max:9});
        create({id:'polish_slider',label:'Polish',keys:['polismin','polismax'],min:0,max:3});
        create({id:'symtry_slider',label:'Symmetry',keys:['symmetmin','symmetmax'],min:0,max:3});
        create({id:'floursence_slider',label:'Fluorescence',keys:['fluromin','fluromax'],min:0,max:4});
        create({id:'depth_vslider',label:'Depth',keys:['depthmin','depthmax'],inputs:['depth_minx','depth_maxs'],min:0,max:100,decimals:1});
        create({id:'table_vslider',label:'Table',keys:['tablemin','tablemax'],inputs:['table_mins','table_maxs'],min:0,max:100,decimals:1});
    });
}(window, window.jQuery));
