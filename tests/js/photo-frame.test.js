import {test} from 'node:test';
import assert from 'node:assert/strict';
import {placement, focus} from '../../public/studio/photo-frame.js';

const targets = [[800,600],[1200,675],[1080,1350],[900,450],[1920,1080],[1000,1000],[250,250],[400,200],[1600,1000]];
const sources = [[4000,3000],[1080,2400],[4200,650],[70,80],[600,600],[300,2000]];

test('Cover stays inside source, with one uniform scale for every target, rotation, pan and zoom', () => {
    for (const [w,h] of sources) for (const [tw,th] of targets) {
        for (const turns of [0,1,2,3]) for (const x of [-1,0.5,2]) for (const zoom of [1,1.45,4]) {
            const p = placement(w,h,tw,th,{fit:false,turns,zoom,x,y:1-x});
            assert.ok(p.left<=1e-6 && p.top<=1e-6);
            assert.ok(p.left+p.width>=tw-1e-6 && p.top+p.height>=th-1e-6);
            assert.ok(Math.abs(p.width / p.height - (turns%2 ? h/w : w/h)) < 1e-6);
            if (zoom === 1) assert.ok(Math.min(p.width-tw,p.height-th)<1e-6);
        }
    }
});
test('Fit keeps the entire photo visible and centred', () => {
    for (const [w,h] of sources) for (const [tw,th] of targets) for (const turns of [0,1]) {
        const p=placement(w,h,tw,th,{fit:true,turns,zoom:4,x:1,y:0});
        assert.ok(p.left>=-1e-6 && p.top>=-1e-6);
        assert.ok(Math.abs(2*p.left+p.width-tw)<1e-6 && Math.abs(2*p.top+p.height-th)<1e-6);
        assert.ok(Math.min(tw-p.width,th-p.height)<1e-6);
    }
});
test('Detail on either side is preferred to a blank centre, even with a portrait source', () => {
    for (const [w,h] of [[100,40],[40,100]]) for (const start of [6,84]) {
        const pixels=new Uint8ClampedArray(w*h*4).fill(255);
        assert.deepEqual(focus(pixels,w,h,1),[0.5,0.5]);
        for(let y=1;y<h;y++) for(let x=1;x<w;x++){
            const t = w>h ? x : y;
            if (t>=start && t<start+10 && t%2) pixels[(y*w+x)*4]=0;
        }
        const center=focus(pixels,w,h,1)[w>h?0:1];
        assert.ok(start===6 ? center<0.3 : center>0.7);
    }
});
