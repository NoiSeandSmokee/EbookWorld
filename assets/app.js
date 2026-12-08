(function(){
  // Menu di động
  var b=document.getElementById('navbtn'),n=document.getElementById('mainnav');
  if(b&&n)b.addEventListener('click',function(){n.classList.toggle('open')});
  // Đóng dropdown tài khoản khi bấm ra ngoài
  document.addEventListener('click',function(e){document.querySelectorAll('details.dd[open]').forEach(function(d){if(!d.contains(e.target))d.removeAttribute('open')})});
  // Hiệu ứng xuất hiện khi cuộn
  var els=document.querySelectorAll('.rv');
  if('IntersectionObserver' in window){
    var io=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}})},{threshold:.12});
    els.forEach(function(el,i){el.style.transitionDelay=(i%3)*90+'ms';io.observe(el)});
  }else els.forEach(function(el){el.classList.add('in')});
  // Đếm số ở phần thống kê
  document.querySelectorAll('[data-count]').forEach(function(el){
    var t=parseInt(el.dataset.count,10)||0,c=0,step=Math.max(1,Math.ceil(t/40));
    if(!t){el.textContent='0';return}
    var h=setInterval(function(){c=Math.min(t,c+step);el.textContent=c;if(c>=t)clearInterval(h)},30);
  });
  // Hiện/ẩn mật khẩu
  document.querySelectorAll('.pw-t').forEach(function(btn){btn.addEventListener('click',function(){var i=btn.parentNode.querySelector('input');i.type=i.type==='password'?'text':'password'})});
  // Xác nhận trước khi xóa
  document.querySelectorAll('form[data-confirm]').forEach(function(f){f.addEventListener('submit',function(e){if(!confirm(f.dataset.confirm))e.preventDefault()})});
  // Đếm ký tự
  document.querySelectorAll('textarea[data-max]').forEach(function(t){
    var c=t.parentNode.querySelector('.counter');if(!c)return;
    var up=function(){c.textContent=t.value.length+' / '+t.dataset.max+' ký tự'};t.addEventListener('input',up);up();
  });
})();
