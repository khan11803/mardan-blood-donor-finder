// Mardan Blood Donor Finder — LIVE validation (likhte hi laal/hara) + keyboard.
// Server (PHP) bhi dobara wohi check karta hai; ye foran batane ke liye hai.
(function(){
'use strict';
var RARE=['hc','cb','iw','tf','fy','yf','jq','qj','xz','zx','vx','qx','uu','ii','yy','hh','ww','kk','jj','vv','xx','zz','qq'];
function rareCount(s){var n=0;for(var i=0;i<RARE.length;i++)if(s.indexOf(RARE[i])>=0)n++;return n;}
function doubleGroups(s){var m=s.match(/(.)\1/g);return m?m.length:0;}
function gibberishWord(w){
  var lw=w.toLowerCase();
  if(/(.)\1\1/.test(lw))return true;                    // JJJ
  if(/[^aeiou]{4,}/.test(lw.replace(/y/g,'a')))return true; // jkbkh (Chaudhry theek)
  if(/[aeiou]{3,}/.test(lw))return true;                // tfuuu
  if(doubleGroups(lw)>=2)return true;                   // tfuuyfyuff (uu+ff)
  if(/[^aeiou]y[^aeiou]/.test(lw))return true;          // fyuff (Ilyas/Maryam theek)
  if(rareCount(lw)>=2)return true;                      // tf+uu+fy...
  var rows=['qwerty','asdf','zxcv','qwer','asdfgh','hjkl'];
  for(var r=0;r<rows.length;r++)if(lw.indexOf(rows[r])>=0)return true;
  return false;
}
function nameError(name){
  name=(name||'').trim().replace(/\s+/g,' ');
  if(!name)return 'Full name likhein.';
  if(!/^[A-Za-z ]+$/.test(name))return 'Please enter your real full name. (Sirf letters, number nahi)';
  var words=name.split(' ');
  if(words.length<2)return 'Please enter your real full name. (Poora naam: pehla + aakhri, maslan Ahmed Khan)';
  if(name.length<5||name.length>60)return 'Please enter your real full name.';
  for(var i=0;i<words.length;i++){
    var w=words[i],lw=w.toLowerCase();
    if(w.length<2)return 'Please enter your real full name.';
    var vowels=(lw.match(/[aeiou]/g)||[]).length;
    if(!vowels&&['ul','al','bin','ibn','md'].indexOf(lw)<0)return 'Please enter your real full name. (Ye naam asal nahi lagta)';
    if(w.length>=4&&(vowels/w.length<0.2||vowels/w.length>0.7))return 'Please enter your real full name. (Ye naam asal nahi lagta)';
    if(gibberishWord(w))return 'Please enter your real full name. (Ye naam asal nahi lagta, maslan Ahmed Khan)';
  }
  return '';
}
function validRealName(n){return nameError(n)==='';}
function usernameError(u){
  u=(u||'').trim();
  if(!u)return 'Username likhein.';
  if(u.length<5)return 'Username kam se kam 5 characters ka ho. (maslan ahmed_khan)';
  if(u.length>30)return 'Username 30 characters se zyada nahi ho sakta.';
  if(!/^[A-Za-z][A-Za-z0-9_]*$/.test(u))return 'Username letter se shuru ho, sirf letters/numbers/underscore. (maslan ahmed_khan)';
  var alpha=u.replace(/[^A-Za-z]/g,'').toLowerCase();
  if(alpha.length<4||!/[aeiou]/.test(alpha))return 'Username asal naam jaisa rakhein. (maslan ahmed_khan)';
  if(gibberishWord(alpha)||rareCount(alpha)>=2)return 'Ye username asal nahi lagta. Apne naam jaisa username rakhein. (maslan ahmed_khan)';
  var v=(alpha.match(/[aeiou]/g)||[]).length;
  if(alpha.length>=5&&(v/alpha.length<0.18||v/alpha.length>0.72))return 'Ye username asal nahi lagta. Apne naam jaisa username rakhein. (maslan ahmed_khan)';
  return '';
}
function passwordError(p){
  p=p||'';
  if(!p)return 'Password likhein.';
  if(p.length<8)return 'Password must be at least 8 characters. (Abhi '+p.length+' hain)';
  return '';
}
function passwordStrength(p){
  p=p||'';var s=0;
  if(p.length>=8)s++;if(p.length>=12)s++;
  if(/[a-z]/.test(p)&&/[A-Z]/.test(p))s++;
  if(/\d/.test(p))s++;if(/[^A-Za-z0-9]/.test(p))s++;
  return s; // 0-5
}
function phoneError(p){
  p=(p||'').trim();
  if(!p)return 'Phone number likhein.';
  if(/[A-Za-z]/.test(p))return 'Please enter a correct mobile number. (Sirf number, letter nahi)';
  var d=p.replace(/\D/g,'');
  if(d.indexOf('92')===0&&d.length===12)d='0'+d.slice(2);
  if(d.length!==11)return 'Please enter a correct mobile number. (11 digit hone chahiye, abhi '+d.length+' hain)';
  if(!/^03\d{9}$/.test(d))return 'Please enter a correct mobile number. (03 se shuru ho)';
  var prefix=parseInt(d.slice(0,4),10);
  if(!((prefix>=300&&prefix<=349)||prefix===355))return 'Please enter a correct mobile number. (Ye kisi Pakistani network ka number nahi)';
  if(/(\d)\1{5,}/.test(d))return 'Please enter a correct mobile number. (Ek hi digit baar baar hai, ye jhoota lagta hai)';
  if(/01234567|12345678|23456789|98765432|87654321|76543210|34567890/.test(d))return 'Please enter a correct mobile number. (Ginti wala number nahi chalta)';
  var sub=d.slice(3);
  if(/^(\d)\1+$/.test(sub)||/^(\d\d)(\1)+(\d)?$/.test(sub))return 'Please enter a correct mobile number. (Ye jhoota lagta hai)';
  var uniq={};d.split('').forEach(function(c){uniq[c]=1;});
  if(Object.keys(uniq).length<4)return 'Please enter a correct mobile number. (Ye jhoota lagta hai)';
  return '';
}
function validPhone(p){return phoneError(p)==='';}
function emailError(v){v=(v||'').trim();if(!v)return '';return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)?'':'Sahi email likhein. (maslan you@example.com)';}
function ageError(v){if(v===''||v==null)return 'Age likhein.';var a=parseInt(v,10);return (a>=18&&a<=60)?'':'Donor age 18 se 60 ke darmiyan ho.';}
function cnicError(v){v=(v||'').trim();if(!v)return '';return /^\d{4}$/.test(v)?'':'CNIC ke aakhri 4 digit likhein, ya khali chhor dein.';}
window.BDValid={name:validRealName,phone:validPhone,username:function(u){return usernameError(u)==='';},
  nameError:nameError,phoneError:phoneError,usernameError:usernameError,passwordError:passwordError};

// ---- LIVE validation: likhte hi (input) aur field chhorne par (blur) ----
var RULES={
  name:{fn:nameError,ok:'✓ Naam theek hai.'},
  patient_name:{fn:nameError,ok:'✓ Naam theek hai.'},
  username:{fn:usernameError,ok:'✓ Username theek hai.'},
  password:{fn:passwordError,ok:'✓ Password theek hai.'},
  phone:{fn:phoneError,ok:'✓ Phone number theek hai.'},
  contact_phone:{fn:phoneError,ok:'✓ Phone number theek hai.'},
  email:{fn:emailError,ok:'✓ Email theek hai.'},
  age:{fn:ageError,ok:'✓ Age theek hai.'},
  cnic_last4:{fn:cnicError,ok:'✓ Theek hai.'}
};
function isLoginForm(form){return !!form.querySelector('input[name="password"][autocomplete="current-password"]');}
function msgEl(input){
  var m=input.parentNode.querySelector(':scope > .field-msg');
  if(!m){m=document.createElement('small');m.className='field-msg';input.insertAdjacentElement('afterend',m);}
  return m;
}
function showState(input,err,okText){
  var m=msgEl(input);
  input.classList.toggle('is-invalid',!!err);
  input.classList.toggle('is-valid',!err);
  input.setAttribute('aria-invalid',err?'true':'false');
  m.textContent=err||okText||'';
  m.className='field-msg '+(err?'field-error':'field-ok');
  return !err;
}
function clearState(input){
  input.classList.remove('is-invalid','is-valid');
  var m=input.parentNode.querySelector(':scope > .field-msg');if(m)m.textContent='';
}
function validateInput(input,force){
  var rule=RULES[input.name];if(!rule)return true;
  var form=input.form;
  // Login par purana chhota password/username laal nahi karna — sirf khali check
  if(form&&isLoginForm(form)){
    if(!input.value.trim())return force?showState(input,input.name==='password'?'Password likhein.':'Username likhein.') : true;
    clearState(input);return true;
  }
  if(!input.value&&!force){clearState(input);return true;}
  var err=rule.fn(input.value);
  var ok=rule.ok;
  if(input.name==='password'&&!err){
    var s=passwordStrength(input.value);
    ok='✓ Password theek hai. Mazbooti: '+['','Kamzor','Kamzor','Theek','Mazboot','Boht mazboot'][Math.min(5,s)]+' ('+s+'/5)';
  }
  return showState(input,err,ok);
}
window.BDValidateForm=function(form){
  var firstBad=null,allOk=true;
  form.querySelectorAll('input').forEach(function(input){
    if(!RULES[input.name])return;
    if(!validateInput(input,true)){allOk=false;if(!firstBad)firstBad=input;}
  });
  if(firstBad)firstBad.focus();
  return allOk;
};
document.querySelectorAll('form').forEach(function(form){
  form.querySelectorAll('input').forEach(function(input){
    if(!RULES[input.name])return;
    input.addEventListener('input',function(){validateInput(input,false);});
    input.addEventListener('blur',function(){if(input.value)validateInput(input,true);});
    if(input.value)validateInput(input,false); // purani value (profile) par hara/laal
  });
  form.addEventListener('submit',function(ev){
    if(!window.BDValidateForm(form))ev.preventDefault();
  });
});

// ---- Keyboard: Enter = submit (native), Arrow keys = agla/pichla field ----
function focusables(){
  return Array.prototype.slice.call(document.querySelectorAll(
    'a[href],button:not([disabled]),input:not([type="hidden"]):not([disabled]),select:not([disabled]),textarea:not([disabled])'
  )).filter(function(el){return el.offsetParent!==null||el===document.activeElement;});
}
document.addEventListener('keydown',function(ev){
  var el=document.activeElement;
  if(!el||el===document.body)return;
  var tag=el.tagName,type=(el.getAttribute&&el.getAttribute('type')||'').toLowerCase();
  if(ev.key==='Enter'){
    if(tag==='TEXTAREA')return;
    if(tag==='BUTTON'||tag==='A')return;
    var form=el.form||el.closest&&el.closest('form');
    if(form){ev.preventDefault();if(form.requestSubmit)form.requestSubmit();else form.submit();}
    return;
  }
  var dir=0;
  if(ev.key==='ArrowDown'||ev.key==='ArrowRight')dir=1;
  else if(ev.key==='ArrowUp'||ev.key==='ArrowLeft')dir=-1;
  else return;
  if((ev.key==='ArrowLeft'||ev.key==='ArrowRight')&&
     (tag==='TEXTAREA'||type==='text'||type==='password'||type==='email'||type==='tel'||type==='search'||type==='number'||!type)){
    try{
      var pos=el.selectionStart,len=(el.value||'').length;
      if(ev.key==='ArrowLeft'&&pos>0)return;
      if(ev.key==='ArrowRight'&&pos<len)return;
    }catch(e){}
  }
  if(tag==='TEXTAREA'&&(ev.key==='ArrowUp'||ev.key==='ArrowDown'))return;
  if(tag==='SELECT'&&(ev.key==='ArrowUp'||ev.key==='ArrowDown'))return;
  if(type==='date'&&(ev.key==='ArrowUp'||ev.key==='ArrowDown'))return;
  var list=focusables(),i=list.indexOf(el);
  if(i<0)return;
  var next=list[i+dir];
  if(next){ev.preventDefault();next.focus();if(next.select&&next.tagName==='INPUT')try{next.select();}catch(e){}}
});

// ---- Image metrics v2 (browser canvas): chehra beech mein? card par likhai? ----
// Sach: ye face DETECTION / card jaisi shakal ka andaza hai, pehchan (recognition) nahi.
// Shak ho to photo rukti hai ya Pending admin — auto-verified kabhi nahi.
window.BDImageMetrics=function(file){
  return new Promise(function(resolve){
    if(!file){resolve(null);return;}
    var img=new Image(),url=URL.createObjectURL(file);
    img.onload=function(){
      try{
        var w=img.naturalWidth,h=img.naturalHeight;
        var cw=Math.min(160,w),ch=Math.max(1,Math.round(h*cw/w));
        var c=document.createElement('canvas');c.width=cw;c.height=ch;
        var ctx=c.getContext('2d');ctx.drawImage(img,0,0,cw,ch);
        var data=ctx.getImageData(0,0,cw,ch).data;
        var vals=[],buckets={},skin=0,skinC=0,centerN=0,green=0,blue=0,bright=0,dark=0,total=cw*ch,edges=0,samples=0;
        var rowDark=[];
        for(var y=0;y<ch;y++){var prev=null,rd=0;for(var x=0;x<cw;x++){
          var i=(y*cw+x)*4,r=data[i],g=data[i+1],b=data[i+2];
          var lum=Math.round(r*0.299+g*0.587+b*0.114);vals.push(lum);
          var mx=Math.max(r,g,b),mn=Math.min(r,g,b),sat=mx-mn;
          buckets[(r>>5)+'-'+(g>>5)+'-'+(b>>5)]=1;
          var isSkin=(r>95&&g>40&&b>20&&r>g&&r>b&&(r-b)>15&&(r-g)>5&&sat>15&&sat<160);
          if(isSkin)skin++;
          // chehra aam tor par beech mein hota hai (25-75% chaura, 8-80% uncha)
          if(x>=cw*0.25&&x<=cw*0.75&&y>=ch*0.08&&y<=ch*0.80){centerN++;if(isSkin)skinC++;}
          if(g>r+30&&g>b+15&&g>60)green++;
          if(b>r+35&&b>g+18&&b>80)blue++;
          if(lum>165&&sat<110)bright++;       // card ka halka/safed hissa
          if(lum<80){dark++;rd++;}
          if(prev!==null){samples++;if(Math.abs(lum-prev)>35)edges++;}
          prev=lum;
        }rowDark.push(rd/cw);}
        var mean=vals.reduce(function(a,v){return a+v;},0)/vals.length;
        var varr=vals.reduce(function(a,v){return a+(v-mean)*(v-mean);},0)/vals.length;
        // Likhai wali lines: woh rows jahan kuch kaala hai lekin poori row kaali nahi
        var textRows=rowDark.filter(function(f){return f>=0.02&&f<=0.45;}).length/Math.max(1,ch);
        URL.revokeObjectURL(url);
        function r4(n){return Math.round(n*10000)/10000;}
        resolve({w:w,h:h,std:Math.round(Math.sqrt(varr)*10)/10,
                 colors:Object.keys(buckets).length,
                 edge:samples?r4(edges/samples):0,
                 skin:r4(skin/total),skinCenter:centerN?r4(skinC/centerN):0,
                 green:r4(green/total),blue:r4(blue/total),
                 bright:r4(bright/total),dark:r4(dark/total),textRows:r4(textRows)});
      }catch(e){URL.revokeObjectURL(url);resolve(null);}
    };
    img.onerror=function(){URL.revokeObjectURL(url);resolve(null);};
    img.src=url;
  });
};
// Selfie/card ka faisla ek jagah — register page yehi use karta hai
window.BDSelfieError=function(m){
  if(!m)return '';
  if(m.w<200||m.h<200)return '⚠ Selfie boht chhoti hai — saaf bari selfie dein, warna account nahi bane ga.';
  if(m.w>m.h*1.25)return '⚠ Selfie khari/square photo dein, leta hua landscape nahi. Chehra saaf nazar aye.';
  if(m.std<8||m.colors<8)return '⚠ Ye blank ya ek rang ki tasveer hai — apni asal selfie dein.';
  if(m.green>0.45||m.blue>0.55)return '⚠ Ye selfie nahi lagti, manzar (scenery) lagta hai — apne chehre ki selfie dein.';
  if((m.skinCenter||0)<0.06||(m.skin||0)<0.035)return '⚠ Tasveer ke beech mein chehra nazar nahi aya — apni saaf selfie dein, chehra beech mein aur bara ho.';
  return '';
};
window.BDCardError=function(m){
  if(!m)return '';
  if(m.w<400||m.h<250)return '⚠ Card ki photo boht chhoti hai — saaf bari photo dein.';
  if(m.w<=m.h)return '⚠ Card leta hua (landscape) photo dein.';
  if(m.std<8||m.colors<8)return '⚠ Ye blank ya ek rang ki tasveer hai — asal CNIC/student card ki photo dein.';
  if(m.green>0.40||m.blue>0.50)return '⚠ Ye card nahi lagta, manzar (scenery) lagta hai — CNIC/student card ki qareeb se photo dein.';
  if((m.bright||0)<0.22)return '⚠ Card nazar nahi aya — card ko qareeb se, roshni mein, poora frame bhar kar photo lein.';
  if((m.textRows||0)<0.20||m.edge<0.008||(m.dark||0)<0.015)return '⚠ Card par likhai nazar nahi aa rahi — saaf card photo dein, likhai parhi jaye.';
  return '';
};
})();
