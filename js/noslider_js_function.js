var diamond_time_load = 500;

function getPriceRangeSliderView(slider_getid, minvalue, maxvalue, startval, endval) {
	var nonLinearSlider = document.getElementById(slider_getid);
        var input0 = document.getElementById('searchminprice');
        var input1 = document.getElementById('searchmaxprice');
        var inputs = [input0, input1];

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': [ startval ],
			'1%': [   150,  50 ],
			'10%': [   500,  100 ],
			'20%': [   10000,  500 ],
			'30%': [   12000,  5000 ],
			'40%': [   45000,  50000 ],
			'50%': [   500000,  100000 ],
                        '60%': [  600000, 100000 ],
                        '100%': [  1000000, 100000 ],
			'max': [ endval ]
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;

	// Display the slider value and how far the handle moved
	// from the left edge of the slider.
	nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
            inputs[handle].value = values[handle];
            
		if ( !handle ) {
			claritymin = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				lowerValue.value = '$' + claritymin.toLocaleString();	
			}
			
			$.cookies.set(minvalue, claritymin);
		} else {
			claritymax = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				//upperValue.value = claritymax.toLocaleString(); //claritymax;
				upperValue.value = '$' + numeral(claritymax).format('0,0');
			}
			
			$.cookies.set(maxvalue, claritymax);
		}
                
                set_input_slider(inputs, nonLinearSlider);
		
		clarity_max = ( claritymax === undefined ? endval : claritymax );
                
                setsession(minvalue, claritymin);
                setsession(maxvalue, clarity_max);
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                setTimeout(slidersearchdiamondslist, diamond_time_load);
	});

	input0.addEventListener('click', function(){
		nonLinearSlider.noUiSlider.set(600);
	});
	console.log('it saved');
	function setSliderHandle(i, value) {
		var r = [null,null];
		r[i] = value;
		nonLinearSlider.noUiSlider.set(r);
	}

	function set_input_slider(inputs, nonLinearSlider) {
		// Listen to keydown events on the input field.
		inputs.forEach(function(input, handle) {

			input.addEventListener('change', function(){
				setSliderHandle(handle, this.value);
			});

			input.addEventListener('keydown', function( e ) {

				var values = nonLinearSlider.noUiSlider.get();
				var value = Number(values[handle]);

				// [[handle0_down, handle0_up], [handle1_down, handle1_up]]
				var steps = nonLinearSlider.noUiSlider.steps();

				// [down, up]
				var step = steps[handle];

				var position;

				// 13 is enter,
				// 38 is key up,
				// 40 is key down.
				switch ( e.which ) {

					case 13:
						setSliderHandle(handle, this.value);
						break;

					case 38:

						// Get step to go increase slider value (up)
						position = step[1];

						// false = no step is set
						if ( position === false ) {
							position = 1;
						}

						// null = edge of slider
						if ( position !== null ) {
							setSliderHandle(handle, value + position);
						}

						break;

					case 40:

						position = step[0];

						if ( position === false ) {
							position = 1;
						}

						if ( position !== null ) {
							setSliderHandle(handle, value - position);
						}

						break;
				}
			});
		});
	}

}
//for color
function getRangecolorSliderView(slider_getid, minvalue, maxvalue, startval, endval) {
	alert('called11');
	var nonLinearSlider = document.getElementById(slider_getid);

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		snap: true,
                connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': startval,
			'6.25%': 1,
                        '18.55%':3,
                        '31.05%':5,
                        '43.35%':7,
                        '55.7%':9,
                        '68.15%':11,
                        '80.5%':13,
                        '93.15%':15,
			'max': endval
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;
var h=0;var k=0;
	// Display the slider value and how far the handle moved
        nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
            
            
		if ( !handle ) {
			claritymin = Math.round( values[handle] );
                        h++;
console.log(claritymin+'_'+h+'lower');
			console.log('here');
//                            if(claritymin==16)
//                            {
//                                nonLinearSlider.noUiSlider.set([parseInt(claritymin)-1,claritymax]);
//                            }
                            
                            if(claritymin!=0)
                            {
                                claritymin = Math.round(parseInt(claritymin)/2);
                            }
                            if(claritymax!=0 && h<2)
                            {
                                claritymax = Math.round(parseInt(claritymax)/2)-1;
                            }
console.log(claritymin+'_'+claritymax+'lower_after');
                        
			$.cookies.set(minvalue, claritymin);
		} else {
                    k++;
			claritymax = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;	
			}
                        console.log(claritymin+'_'+k+'_uper');
                            if(claritymin!=0 && k<2)
                            {
                                claritymin = Math.round(parseInt(claritymin)/2)-1
                            }
                            if(claritymax!=0)
                            {
                                claritymax = Math.round(parseInt(claritymax)/2)-1
                            }
                            console.log(claritymin+'_'+claritymax+'_update');
//                            if(claritymax==5)
//                            {
//                                nonLinearSlider.noUiSlider.set([1, 4]);
//                            }
                        }
			$.cookies.set(maxvalue, claritymax);
		
		console.log(claritymin+'_'+claritymax+'outer');
		clarity_max = ( claritymax === undefined ? endval/2 : claritymax );
                console.log(claritymin+'_'+clarity_max);
                setsession(minvalue, claritymin);
                setsession(maxvalue, clarity_max);
                
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                setTimeout(slidersearchdiamondslist, diamond_time_load);
	});
	// from the left edge of the slider.
	
}

//for cut
function getRangecutSliderView(slider_getid, minvalue, maxvalue, startval, endval) {
	var nonLinearSlider = document.getElementById(slider_getid);

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		snap: true,
                connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': startval,
			'17.8%': 1,
                        '51.5%':3,
                        '82.66%':5,
			'max': endval
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;
var h=0;var k=0;
	// Display the slider value and how far the handle moved
        nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
            
            
		if ( !handle ) {
			claritymin = Math.round( values[handle] );
                        h++;
console.log(claritymin+'_'+h+'lower');
//                            if(claritymin==16)
//                            {
//                                nonLinearSlider.noUiSlider.set([parseInt(claritymin)-1,claritymax]);
//                            }
                            
                            if(claritymin!=0)
                            {
                                claritymin = Math.round(parseInt(claritymin)/2);
                            }
                            if(claritymax!=0 && h<2)
                            {
                                claritymax = Math.round(parseInt(claritymax)/2)-1;
                            }
console.log(claritymin+'_'+claritymax+'lower_after');
                        
			$.cookies.set(minvalue, claritymin);
		} else {
                    k++;
			claritymax = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;	
			}
                        console.log(claritymin+'_'+k+'_uper');
                            if(claritymin!=0 && k<2)
                            {
                                claritymin = Math.round(parseInt(claritymin)/2)-1
                            }
                            if(claritymax!=0)
                            {
                                claritymax = Math.round(parseInt(claritymax)/2)-1
                            }
                            console.log(claritymin+'_'+claritymax+'_update');
//                            if(claritymax==5)
//                            {
//                                nonLinearSlider.noUiSlider.set([1, 4]);
//                            }
                        }
			$.cookies.set(maxvalue, claritymax);
		
		console.log(claritymin+'_'+claritymax+'outer');
		clarity_max = ( claritymax === undefined ? endval/2 : claritymax );
                console.log(claritymin+'_'+clarity_max);
                setsession(minvalue, claritymin);
                //setsession(maxvalue, clarity_max);
                setsession(maxvalue, claritymax);
                //alert(claritymin + '=' + claritymax);
                
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                setTimeout(slidersearchdiamondslist, diamond_time_load);
                //$( this ).keyup('slidersearchdiamondslist');
	});
	// from the left edge of the slider.
	
}
//clarity
function getRangeclaritySliderView(slider_getid, minvalue, maxvalue, startval, endval) {
	var nonLinearSlider = document.getElementById(slider_getid);

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		snap: true,
                connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': [ startval ],
			'max': [ endval ]
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;
var h=0;var k=0;
	// Display the slider value and how far the handle moved
        nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
            
            
		if ( !handle ) {
			claritymin = Math.round( values[handle] );
                        h++;
console.log(claritymin+'_'+h+'lower');
//                            if(claritymin==16)
//                            {
//                                nonLinearSlider.noUiSlider.set([parseInt(claritymin)-1,claritymax]);
//                            }
                            
                            if(claritymin!=0)
                            {
                                claritymin = Math.round(parseInt(claritymin)/2);
                            }
                            if(claritymax!=0 && h<2)
                            {
                                claritymax = Math.round(parseInt(claritymax)/2)-1;
                            }
console.log(claritymin+'_'+claritymax+'lower_after');
                        
			$.cookies.set(minvalue, claritymin);
		} else {
                    k++;
			claritymax = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;	
			}
                        console.log(claritymin+'_'+k+'_uper');
                            if(claritymin!=0 && k<2)
                            {
                                claritymin = Math.round(parseInt(claritymin)/2)
                            }
                            if(claritymax!=0)
                            {
                                claritymax = Math.round(parseInt(claritymax)/2)-1;
                            }
                            console.log(claritymin+'_'+claritymax+'_update');
//                            if(claritymax==5)
//                            {
//                                nonLinearSlider.noUiSlider.set([1, 4]);
//                            }
                        }
			$.cookies.set(maxvalue, claritymax);
		
		console.log(claritymin+'_'+claritymax+'outer');
		clarity_max = ( claritymax === undefined ? endval/2 : claritymax );
                console.log(claritymin+'_'+clarity_max);
                setsession(minvalue, claritymin);
                setsession(maxvalue, clarity_max);
                
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                setTimeout(slidersearchdiamondslist, diamond_time_load);
	});
	// from the left edge of the slider.
	
}



function getRangeSliderView(slider_getid, minvalue, maxvalue, startval, endval) {
	var nonLinearSlider = document.getElementById(slider_getid);

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': [ startval ],
			'1': [ 1, 1 ],
			'max': [ endval ]
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;

	// Display the slider value and how far the handle moved
	// from the left edge of the slider.
	nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
		if ( !handle ) {
			claritymin = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				lowerValue.value = '$' + claritymin.toLocaleString();	
			}
			
			$.cookies.set(minvalue, claritymin);
		} else {
			claritymax = Math.round( values[handle] );
			if(slider_getid == 'pricesv_slder') {
				upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;	
			}
			
			$.cookies.set(maxvalue, claritymax);
		}
		
		clarity_max = ( claritymax === undefined ? endval : claritymax );
                
                setsession(minvalue, claritymin);
                setsession(maxvalue, clarity_max);
                
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                setTimeout(slidersearchdiamondslist, diamond_time_load);
                remove_slider_bgclass(slider_getid);
                set_toggle_btn(slider_getid);
	});
}


function getRangeSliderView1(slider_getid, minvalue, maxvalue, startval, endval) {
    var nonLinearSlider = document.getElementById(slider_getid);

    noUiSlider.create(nonLinearSlider, {
        //connect: true,
        //behaviour: 'tap',
        start: [ startval, endval ],
        snap: true,
        connect: true,
        range: {
            // Starting at 500, step the value by 500,
            // until 4000 is reached. From there, step by 1000.
            'min': startval,
            '6.25%': 2,
            '18.5%':3,
            '30.05%':5,
            '44.35%':7,
            '54%':9,
            '66.15%':11,
            '80%':13,
            '92.5%':15,
            'max': endval
        }
    });

    var lowerValue = document.getElementById(minvalue),
        //lowerOffset = document.getElementById('lower-offset'),
        upperValue = document.getElementById(maxvalue),
        //upperOffset = document.getElementById('upper-offset'),
        handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;
    var h=0;var k=0;
    // Display the slider value and how far the handle moved
    nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {


        if ( !handle ) {
            claritymin = Math.round( values[handle] );
            h++;
            console.log(claritymin+'_'+h+'lower');
            console.log('here');
//                            if(claritymin==16)
//                            {
//                                nonLinearSlider.noUiSlider.set([parseInt(claritymin)-1,claritymax]);
//                            }

            if(claritymin!=0)
            {
                claritymin = Math.round(parseInt(claritymin)/2);
            }
            if(claritymax!=0 && h<2)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1;
            }
            console.log(claritymin+'_'+claritymax+'lower_after');

            $.cookies.set(minvalue, claritymin);
        } else {
            k++;
            claritymax = Math.round( values[handle] );
            if(slider_getid == 'pricesv_slder') {
                upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;
            }
            console.log(claritymin+'_'+k+'_uper');
            if(claritymin!=0 && k<2)
            {
                claritymin = Math.round(parseInt(claritymin)/2)-1
            }
            if(claritymax!=0)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1
            }
            console.log(claritymin+'_'+claritymax+'_update');
//                            if(claritymax==5)
//                            {
//                                nonLinearSlider.noUiSlider.set([1, 4]);
//                            }
        }
        $.cookies.set(maxvalue, claritymax);

        console.log(claritymin+'_'+claritymax+'outer');
        clarity_max = ( claritymax === undefined ? endval/2 : claritymax );
        console.log(claritymin+'_'+clarity_max);
        setsession(minvalue, claritymin);
        setsession(maxvalue, clarity_max);

        //couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
        setTimeout(slidersearchdiamondslist, diamond_time_load);
    });
}

function set_toggle_btn(box_class) {
    $('.'+box_class+':first-child').hide();
    $('.'+box_class+':last-child').show();
}

///// display decimal values in input files like: carat, depth, table, etc
function getCaratRangeDecimalValue(slider_getid, minvalue, maxvalue, startval, endval) {
	var nonLinearSlider = document.getElementById(slider_getid);

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': [ startval ],
			'max': [ endval ]
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;

	// Display the slider value and how far the handle moved
	// from the left edge of the slider.
        
	nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
		if ( !handle ) {
			claritymin = values[handle];
			lowerValue.value = claritymin;
			$.cookies.set(minvalue, claritymin);
		} else {
			claritymax = ( values[handle] === undefined ? maxvalue : values[handle] );
			upperValue.value = claritymax;			
			$.cookies.set(maxvalue, claritymax);
		}
		clarity_max = ( claritymax === undefined ? endval : claritymax );
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                
                setsession(minvalue, claritymin);
                setsession(maxvalue, clarity_max);
                
                setTimeout(slidersearchdiamondslist, diamond_time_load);
                remove_slider_bgclass(slider_getid);
                set_toggle_btn(slider_getid);
	});
}
///// display decimal values in input files like: carat, depth, table, etc
function getRangeDecimalValue(slider_getid, minvalue, maxvalue, startval, endval) {
	var nonLinearSlider = document.getElementById(slider_getid);

	noUiSlider.create(nonLinearSlider, {
		//connect: true,
		//behaviour: 'tap',
		start: [ startval, endval ],
		connect: true,
		range: {
			// Starting at 500, step the value by 500,
			// until 4000 is reached. From there, step by 1000.
			'min': [ startval ],
			'max': [ endval ]
		}
	});
	
	var lowerValue = document.getElementById(minvalue),
	//lowerOffset = document.getElementById('lower-offset'),
	upperValue = document.getElementById(maxvalue),
	//upperOffset = document.getElementById('upper-offset'),
	handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;

	// Display the slider value and how far the handle moved
	// from the left edge of the slider.
        
	nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {
		if ( !handle ) {
			claritymin = values[handle];
			lowerValue.value = numeral(claritymin).format('0.00') + '';
			$.cookies.set(minvalue, claritymin);
		} else {
			claritymax = ( values[handle] === undefined ? maxvalue : values[handle] );
			upperValue.value = numeral(claritymax).format('0.00') + '';			
			$.cookies.set(maxvalue, claritymax);
		}
		clarity_max = ( claritymax === undefined ? endval : claritymax );
		//couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
                
                setsession(minvalue, claritymin);
                setsession(maxvalue, clarity_max);
                
                setTimeout(slidersearchdiamondslist, diamond_time_load);
                remove_slider_bgclass(slider_getid);
                set_toggle_btn(slider_getid);
	});
}

/*function for engagement views*/

function getRangeSliderView2(slider_getid, minvalue, maxvalue, startval, endval) {
    var nonLinearSlider = document.getElementById(slider_getid);

    noUiSlider.create(nonLinearSlider, {
        //connect: true,
        //behaviour: 'tap',
        start: [ startval, endval ],
        snap: true,
        connect: true,
        range: {
            // Starting at 500, step the value by 500,
            // until 4000 is reached. From there, step by 1000.
            'min': startval,
            '6.25%': 2,
            '14.2%':3,
            '26.05%':5,
            '36.35%':7,
            '47%':9,
            '58.15%':11,
            '69.5%':13,
            '80.5%':15,
            '92.%':17,
            'max': endval
        }
    });

    var lowerValue = document.getElementById(minvalue),
        //lowerOffset = document.getElementById('lower-offset'),
        upperValue = document.getElementById(maxvalue),
        //upperOffset = document.getElementById('upper-offset'),
        handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;
    var h=0;var k=0;
    // Display the slider value and how far the handle moved
    nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {


        if ( !handle ) {
            claritymin = Math.round( values[handle] );
            h++;
            console.log(claritymin+'_'+h+'lower');
            console.log('here');
//                            if(claritymin==16)
//                            {
//                                nonLinearSlider.noUiSlider.set([parseInt(claritymin)-1,claritymax]);
//                            }

            if(claritymin!=0)
            {
                claritymin = Math.round(parseInt(claritymin)/2);
            }
            if(claritymax!=0 && h<2)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1;
            }
            console.log(claritymin+'_'+claritymax+'lower_after');

            $.cookies.set(minvalue, claritymin);
        } else {
            k++;
            claritymax = Math.round( values[handle] );
            if(slider_getid == 'pricesv_slder') {
                upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;
            }
            console.log(claritymin+'_'+k+'_uper');
            if(claritymin!=0 && k<2)
            {
                claritymin = Math.round(parseInt(claritymin)/2)-1
            }
            if(claritymax!=0)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1
            }
            console.log(claritymin+'_'+claritymax+'_update');
//                            if(claritymax==5)
//                            {
//                                nonLinearSlider.noUiSlider.set([1, 4]);
//                            }
        }
        $.cookies.set(maxvalue, claritymax);

        console.log(claritymin+'_'+claritymax+'outer');
        clarity_max = ( claritymax === undefined ? endval/2 : claritymax );
        console.log(claritymin+'_'+clarity_max);
        setsession(minvalue, claritymin);
        setsession(maxvalue, clarity_max);

        //couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
        setTimeout(slidersearchdiamondslist, diamond_time_load);
    });
    // from the left edge of the slider.

}

function getRangeSliderViewFloursence1(slider_getid, minvalue, maxvalue, startval, endval) {
    var nonLinearSlider = document.getElementById(slider_getid);

    noUiSlider.create(nonLinearSlider, {
        //connect: true,
        //behaviour: 'tap',
        start: [ startval, endval ],
        snap: true,
        connect: true,
        range: {
            // Starting at 500, step the value by 500,
            // until 4000 is reached. From there, step by 1000.
            'min': startval,
            '13%': 2,
            '37%':3,
            '65%':5,
            '90':7,
            'max': endval
        }
    });

    var lowerValue = document.getElementById(minvalue),
        //lowerOffset = document.getElementById('lower-offset'),
        upperValue = document.getElementById(maxvalue),
        //upperOffset = document.getElementById('upper-offset'),
        handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;
    var h=0;var k=0;
    // Display the slider value and how far the handle moved
    nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {


        if ( !handle ) {
            claritymin = Math.round( values[handle] );
            h++;
            console.log(claritymin+'_'+h+'lower');
            console.log('here');
//                            if(claritymin==16)
//                            {
//                                nonLinearSlider.noUiSlider.set([parseInt(claritymin)-1,claritymax]);
//                            }

            if(claritymin!=0)
            {
                claritymin = Math.round(parseInt(claritymin)/2);
            }
            if(claritymax!=0 && h<2)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1;
            }
            console.log(claritymin+'_'+claritymax+'lower_after');

            $.cookies.set(minvalue, claritymin);
        } else {
            k++;
            claritymax = Math.round( values[handle] );
            if(slider_getid == 'pricesv_slder') {
                upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;
            }
            console.log(claritymin+'_'+k+'_uper');
            if(claritymin!=0 && k<2)
            {
                claritymin = Math.round(parseInt(claritymin)/2)-1
            }
            if(claritymax!=0)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1
            }
            console.log(claritymin+'_'+claritymax+'_update');
//                            if(claritymax==5)
//                            {
//                                nonLinearSlider.noUiSlider.set([1, 4]);
//                            }
        }
        $.cookies.set(maxvalue, claritymax);

        console.log(claritymin+'_'+claritymax+'outer');
        clarity_max = ( claritymax === undefined ? endval/2 : claritymax );
        console.log(claritymin+'_'+clarity_max);
        setsession(minvalue, claritymin);
        setsession(maxvalue, clarity_max);

        //couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
        setTimeout(slidersearchdiamondslist, diamond_time_load);
    });
    // from the left edge of the slider.

}
function getRangeSliderViewPolish1(slider_getid, minvalue, maxvalue, startval, endval) {
    var nonLinearSlider = document.getElementById(slider_getid);

    noUiSlider.create(nonLinearSlider, {
        //connect: true,
        //behaviour: 'tap',
        start: [ startval, endval ],
        snap: true,
        connect: true,
        range: {
            // Starting at 500, step the value by 500,
            // until 4000 is reached. From there, step by 1000.
            'min': startval,
            '15%': 2,
            '46%':3,
            '79%':5,
            'max': endval
        }
    });

    var lowerValue = document.getElementById(minvalue),
        //lowerOffset = document.getElementById('lower-offset'),
        upperValue = document.getElementById(maxvalue),
        //upperOffset = document.getElementById('upper-offset'),
        handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;
    var h=0;var k=0;
    // Display the slider value and how far the handle moved
    nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {


        if ( !handle ) {
            claritymin = Math.round( values[handle] );
            h++;
            console.log(claritymin+'_'+h+'lower');
            console.log('here');
//                            if(claritymin==16)
//                            {
//                                nonLinearSlider.noUiSlider.set([parseInt(claritymin)-1,claritymax]);
//                            }

            if(claritymin!=0)
            {
                claritymin = Math.round(parseInt(claritymin)/2);
            }
            if(claritymax!=0 && h<2)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1;
            }
            console.log(claritymin+'_'+claritymax+'lower_after');

            $.cookies.set(minvalue, claritymin);
        } else {
            k++;
            claritymax = Math.round( values[handle] );
            if(slider_getid == 'pricesv_slder') {
                upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;
            }
            console.log(claritymin+'_'+k+'_uper');
            if(claritymin!=0 && k<2)
            {
                claritymin = Math.round(parseInt(claritymin)/2)-1
            }
            if(claritymax!=0)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1
            }
            console.log(claritymin+'_'+claritymax+'_update');
//                            if(claritymax==5)
//                            {
//                                nonLinearSlider.noUiSlider.set([1, 4]);
//                            }
        }
        $.cookies.set(maxvalue, claritymax);

        console.log(claritymin+'_'+claritymax+'outer');
        clarity_max = ( claritymax === undefined ? endval/2 : claritymax );
        console.log(claritymin+'_'+clarity_max);
        setsession(minvalue, claritymin);
        setsession(maxvalue, clarity_max);

        //couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
        setTimeout(slidersearchdiamondslist, diamond_time_load);
    });
    // from the left edge of the slider.

}
function getRangeSliderViewSymetry1(slider_getid, minvalue, maxvalue, startval, endval) {
    var nonLinearSlider = document.getElementById(slider_getid);

    noUiSlider.create(nonLinearSlider, {
        //connect: true,
        //behaviour: 'tap',
        start: [ startval, endval ],
        snap: true,
        connect: true,
        range: {
            // Starting at 500, step the value by 500,
            // until 4000 is reached. From there, step by 1000.
            'min': startval,
            '15%': 2,
            '46%':3,
            '79%':5,
            'max': endval
        }
    });

    var lowerValue = document.getElementById(minvalue),
        //lowerOffset = document.getElementById('lower-offset'),
        upperValue = document.getElementById(maxvalue),
        //upperOffset = document.getElementById('upper-offset'),
        handles = nonLinearSlider.getElementsByClassName('noUi-handle'), claritymin, claritymax, clarity_max;
    var h=0;var k=0;
    // Display the slider value and how far the handle moved
    nonLinearSlider.noUiSlider.on('update', function ( values, handle ) {


        if ( !handle ) {
            claritymin = Math.round( values[handle] );
            h++;
            console.log(claritymin+'_'+h+'lower');
            console.log('here');
//                            if(claritymin==16)
//                            {
//                                nonLinearSlider.noUiSlider.set([parseInt(claritymin)-1,claritymax]);
//                            }

            if(claritymin!=0)
            {
                claritymin = Math.round(parseInt(claritymin)/2);
            }
            if(claritymax!=0 && h<2)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1;
            }
            console.log(claritymin+'_'+claritymax+'lower_after');

            $.cookies.set(minvalue, claritymin);
        } else {
            k++;
            claritymax = Math.round( values[handle] );
            if(slider_getid == 'pricesv_slder') {
                upperValue.value = '$' + claritymax.toLocaleString(); //claritymax;
            }
            console.log(claritymin+'_'+k+'_uper');
            if(claritymin!=0 && k<2)
            {
                claritymin = Math.round(parseInt(claritymin)/2)-1
            }
            if(claritymax!=0)
            {
                claritymax = Math.round(parseInt(claritymax)/2)-1
            }
            console.log(claritymin+'_'+claritymax+'_update');
//                            if(claritymax==5)
//                            {
//                                nonLinearSlider.noUiSlider.set([1, 4]);
//                            }
        }
        $.cookies.set(maxvalue, claritymax);

        console.log(claritymin+'_'+claritymax+'outer');
        clarity_max = ( claritymax === undefined ? endval/2 : claritymax );
        console.log(claritymin+'_'+clarity_max);
        setsession(minvalue, claritymin);
        setsession(maxvalue, clarity_max);

        //couplemodifyresult(minvalue, claritymin, maxvalue, clarity_max);
        setTimeout(slidersearchdiamondslist, diamond_time_load);
    });
    // from the left edge of the slider.

}


/*function for engagement views*/