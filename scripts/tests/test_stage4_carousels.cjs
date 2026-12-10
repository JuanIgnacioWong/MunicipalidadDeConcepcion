/* Exercise the production rotation controller with deterministic timers; no browser automation. */
const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const path = require('node:path');
const root = process.argv[2] || path.resolve(__dirname, '../..');
const source = fs.readFileSync(path.join(root, 'wp-content/themes/sitio-cero/assets/js/main.js'), 'utf8');
const start = source.indexOf('    const createCarouselRotation =');
const end = source.indexOf('    const scrollBehavior =', start);
assert(start > 0 && end > start);
class Events {
    constructor() { this.events = {}; }
    addEventListener(name, fn) { (this.events[name] ||= []).push(fn); }
    emit(name, event = {}) { for (const fn of this.events[name] || []) fn(event); }
}
const timers = new Map();
const stored = new Map();
const motion = new Events(); motion.matches = false;
const document = new Events(); document.hidden = false;
const window = {matchMedia:()=>motion, setInterval:(fn)=>{const id = {};timers.set(id, fn);return id;}, clearInterval:(id)=>timers.delete(id)};
const create = vm.runInNewContext(source.slice(start, end) + '\ncreateCarouselRotation;', {window,document,sessionStorage:{getItem:k=>stored.get(k),setItem:(k,v)=>stored.set(k,v)}});
const button = new Events();button.dataset={pauseText:'Pausar',playText:'Reproducir',carouselLabel:'prueba'};button.setAttribute=(k,v)=>button[k]=v;
const scope = new Events();scope.dataset={};scope.querySelector=()=>button;
let advances=0;
const rotation=create(scope,()=>advances++,6000,{key:'test'});
let checks=0;function check(value){assert(value);checks++;}
check(timers.size===1);
for (const fn of timers.values()) fn();check(advances===1);
button.emit('click');check(timers.size===0 && scope.dataset.carouselPaused==='true');
scope.emit('mouseleave');document.emit('visibilitychange');rotation.start();check(timers.size===0);
button.emit('click');check(timers.size===1 && scope.dataset.carouselPaused==='false');
scope.emit('mouseenter');check(timers.size===0);
scope.emit('mouseleave');check(timers.size===1);
scope.emit('focusin',{target:{}});check(timers.size===0);
scope.emit('mouseleave');rotation.start();check(timers.size===0);
check(stored.get('sitio-cero-carousel:test')==='paused');
button.emit('click');check(timers.size===1);
motion.matches=true;motion.emit('change');check(timers.size===0 && button.disabled);
rotation.start();check(timers.size===0);
motion.matches=false;motion.emit('change');check(timers.size===1 && !button.disabled);
document.hidden=true;document.emit('visibilitychange');check(timers.size===0);
document.hidden=false;document.emit('visibilitychange');check(timers.size===1);
scope.emit('touchstart');check(timers.size===0);
rotation.stop();
const secondScope = new Events();secondScope.dataset={};secondScope.querySelector=()=>null;
create(secondScope,()=>{},6000,{key:'test'});check(timers.size===0 && secondScope.dataset.carouselPaused==='true');
// The concursos accordion must remain operable when CSS transitions are disabled.
function accordionFixture(reduced) {
    const callbacks = {};
    const timeouts = [];
    const body = {style:{},scrollHeight:42,offsetHeight:42,addEventListener:(k,fn)=>{callbacks[k]=fn;},removeEventListener:()=>{}};
    const summary = {addEventListener:(k,fn)=>{callbacks.click=fn;}};
    const attrs = new Set();
    const classes = new Set();
    const detail = {dataset:{},classList:{add:x=>classes.add(x),remove:x=>classes.delete(x)},setAttribute:k=>attrs.add(k),removeAttribute:k=>attrs.delete(k),hasAttribute:k=>attrs.has(k),querySelector:s=>s==='summary'?summary:body};
    const root = {classList:{add:()=>{}}};
    vm.runInNewContext(fs.readFileSync(path.join(process.argv[2] || path.resolve(__dirname, '../..'),'wp-content/themes/sitio-cero/assets/js/concursos-publicos.js'),'utf8'), {
        document:{addEventListener:(k,fn)=>fn(),querySelectorAll:s=>s.endsWith(' details')?[detail]:[root]},
        window:{matchMedia:()=>({matches:reduced}),setTimeout:fn=>timeouts.push(fn)},requestAnimationFrame:fn=>fn()
    });
    return {detail,body,click:()=>callbacks.click({preventDefault:()=>{}}),finish:()=>{for(const fn of timeouts.splice(0))fn();}};
}
const reducedAccordion=accordionFixture(true);
reducedAccordion.click();check(reducedAccordion.detail.hasAttribute('open')&&reducedAccordion.detail.dataset.animating==='0');
reducedAccordion.click();check(!reducedAccordion.detail.hasAttribute('open')&&reducedAccordion.detail.dataset.animating==='0');
const animatedAccordion=accordionFixture(false);
animatedAccordion.click();check(animatedAccordion.detail.dataset.animating==='1');
animatedAccordion.finish();check(animatedAccordion.body.style.height==='auto'&&animatedAccordion.detail.dataset.animating==='0');
animatedAccordion.click();animatedAccordion.finish();check(!animatedAccordion.detail.hasAttribute('open'));
console.log(JSON.stringify({status:'passed',checks,includes:'rotation and accordion'}));
