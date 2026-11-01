const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

class Element {
    constructor(id) {
        this.id = id;
        this.value = '';
        this.children = [];
        this.style = {};
        this.events = {};
    }
    appendChild(child) { this.children.push(child); return child; }
    setAttribute(name, value) { this[name] = value; }
    getBoundingClientRect() { return {left:0,width:400}; }
    setPointerCapture(id) { this.capturedPointer = id; }
    addEventListener(name, handler) { (this.events[name] ||= []).push(handler); }
    fire(name) { (this.events[name] || []).forEach(handler => handler({key: name})); }
}

const ids = ['pricesv_slder','carat_vslider','cutv_slider','colrs_slider','sliders',
    'polish_slider','symtry_slider','floursence_slider','depth_vslider','table_vslider',
    'searchminprice','searchmaxprice','caratmin','caratmax','three-stone-filter-error',
    'cutmin','cutmax','colormin','colormax','claritymin','claritymax',
    'polismin','polismax','symmetmin','symmetmax','fluromin','fluromax',
    'depthmin','depthmax','tablemin','tablemax','depth_minx','depth_maxs','table_mins','table_maxs'];
const elements = Object.fromEntries(ids.map(id => [id, new Element(id)]));
Object.assign(elements.searchminprice, {value:'$150'});
Object.assign(elements.searchmaxprice, {value:'$1,000,000'});
Object.assign(elements.caratmin, {value:'0.07'});
Object.assign(elements.caratmax, {value:'15'});
for (const [id, value] of Object.entries({cutmax:3,colormax:8,claritymax:9,polismax:3,symmetmax:3,fluromax:4,depthmax:100,tablemax:100})) elements[id].value = value;

let reloads = 0;
const requests = [];
const timers = [];
const resolved = {
    then(fn) { fn(); return this; },
    always(fn) { fn(); return this; },
    state() { return 'resolved'; }
};
function $(target) {
    if (typeof target === 'function') { target(); return; }
    const element = typeof target === 'string' ? elements[target.slice(1)] : target;
    return {
        val(value) { if (value === undefined) return element && element.value; element.value = value; return this; },
        on(names, handler) { names.split(' ').forEach(name => element.addEventListener(name, handler)); return this; },
        flexReload() { reloads++; return this; },
        text() { return this; },
        show() { return this; }
    };
}
$.Deferred = () => ({resolve: () => ({promise: () => resolved})});
$.post = url => { requests.push(url); return resolved; };
const context = {
    window: {jQuery:$, base_url:'https://example.test/'},
    document: {getElementById:id => elements[id], createElement:() => new Element()},
    setTimeout:fn => { timers.push(fn); return timers.length; },
    clearTimeout:() => {},
    console
};
vm.runInNewContext(fs.readFileSync('js/three_stone_filters.js', 'utf8'), context);

assert.equal(elements.pricesv_slder.children.length, 3);
assert.equal(elements.pricesv_slder.children[2].value, 1000);
elements.searchminprice.value = '$850';
elements.searchminprice.fire('change');
assert.equal(elements.searchminprice.value, '$850');
assert.ok(elements.pricesv_slder.children[1].value > 0);
timers.pop()();
assert.ok(requests.includes('https://example.test/site/setsession/searchminprice/850'));
assert.equal(reloads, 1);

elements.caratmax.value = '2.5';
elements.caratmax.fire('change');
assert.equal(elements.caratmax.value, 2.5);
assert.ok(elements.carat_vslider.children[2].value < 1000);
timers.pop()();
assert.ok(requests.includes('https://example.test/site/setsession/caratmax/2.5'));

const priceHost = elements.pricesv_slder;
const pointer = (name, x) => priceHost.firePointer(name, x);
priceHost.firePointer = function(name, x) {
    (this.events[name] || []).forEach(handler => handler({clientX:x,button:0,pointerId:7,pointerType:'mouse',preventDefault(){}}));
};
pointer('pointerdown', 391);
pointer('pointermove', 250);
pointer('pointerup', 250);
assert.equal(priceHost.capturedPointer, 7);
assert.ok(Number(String(elements.searchmaxprice.value).replace(/[$,]/g, '')) < 1000000);
timers.pop()();
assert.ok(requests.some(url => url.includes('/site/setsession/searchmaxprice/')));

const cutLowHandle = elements.cutv_slider.children[1];
cutLowHandle.value = 500;
cutLowHandle.fire('input');
cutLowHandle.fire('change');
assert.equal(elements.cutmin.value, 2);
timers.pop()();
assert.ok(requests.includes('https://example.test/site/setsession/cutmin/2'));
assert.equal(reloads, 4);
console.log('Three-stone slider input, drag, session update, and grid reload checks passed.');
