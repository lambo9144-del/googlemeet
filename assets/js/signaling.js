class MeetSignaling {
 constructor(code, handlers={}){this.code=code;this.id=(crypto.randomUUID?crypto.randomUUID():(''+Date.now()+Math.random()).replace('.',''));this.handlers=handlers;this.timer=null;this.since=0;this.running=false;}
 async call(action,data={}){const r=await fetch('api/signal.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action,code:this.code,participantId:this.id,...data})});const j=await r.json();if(!r.ok||!j.ok)throw new Error(j.error||'Signaling error');return j;}
 async join(name,mic,cam){await this.call('join',{name,mic,cam});this.running=true;await this.poll();this.timer=setInterval(()=>this.poll().catch(console.error),750);}
 async poll(){if(!this.running)return;const s=window.meetState||{};const r=await this.call('heartbeat',{mic:!!s.mic,cam:!!s.cam,screen:!!s.screen,hand:!!s.hand,since:this.since});(r.signals||[]).forEach(x=>this.handlers.signal?.(x));(r.events||[]).forEach(e=>{this.since=Math.max(this.since,e.id);this.handlers.event?.(e)});this.handlers.participants?.(r.participants||[]);}
 sendSignal(to,payload){return this.call('signal',{to,payload});}
 sendEvent(type,data){return this.call('event',{type,data});}
 async leave(){this.running=false;clearInterval(this.timer);try{await this.call('leave')}catch(e){}}
}