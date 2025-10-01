// Shared interactions for site

// Mobile nav toggle (hamburger)
function toggleNav(){
  const nav = document.querySelector('.nav');
  if(!nav) return;
  nav.style.display = nav.style.display === 'flex' ? 'none' : 'flex';
}

// Smooth anchor behaviour
document.addEventListener('click', function(e){
  const a = e.target.closest('a[href^="#"]');
  if(!a) return;
  const href = a.getAttribute('href');
  const target = document.querySelector(href);
  if(target){ e.preventDefault(); target.scrollIntoView({behavior:'smooth'}); }
});

// Modal login/register (if present)
const modalBackdrop = document.getElementById('modalBackdrop');
const openLoginBtn = document.getElementById('openLoginBtn');
if(openLoginBtn){
  openLoginBtn.addEventListener('click', openModal);
}
function openModal(){
  if(!modalBackdrop) return;
  modalBackdrop.style.display = 'flex';
  modalBackdrop.setAttribute('aria-hidden','false');
}
function closeModal(){
  if(!modalBackdrop) return;
  modalBackdrop.style.display = 'none';
  modalBackdrop.setAttribute('aria-hidden','true');
}
if(modalBackdrop){
  modalBackdrop.addEventListener('click', (e)=>{ if(e.target === modalBackdrop) closeModal(); });
  document.addEventListener('keydown', (e)=>{ if(e.key === 'Escape') closeModal(); });
}

// Demo form handlers
function handleAppointmentSubmit(e){
  e.preventDefault();
  const msg = document.getElementById('appointmentMsg');
  if(msg) msg.textContent = 'Appointment requested. Clinic will contact you to confirm.';
  e.target.reset();
}
function handleContactSubmit(e){
  e.preventDefault();
  const msg = document.getElementById('contactMsg');
  if(msg) msg.textContent = 'Message sent. We will reply within 48 hours.';
  e.target.reset();
}

document.addEventListener('DOMContentLoaded', ()=>{
  const apForm = document.getElementById('appointmentForm');
  if(apForm) apForm.addEventListener('submit', handleAppointmentSubmit);
  const contactForm = document.getElementById('contactForm');
  if(contactForm) contactForm.addEventListener('submit', handleContactSubmit);

  // Attach login page behavior if present
  (function authInit(){
    const form = document.getElementById('authForm');
    if(!form) return;
    const email = document.getElementById('email');
    const pwd = document.getElementById('password');
    const toggle = document.getElementById('togglePwd');
    const msg = document.getElementById('message');
    const openRegister = document.getElementById('openRegister');

    if(toggle && pwd){
      toggle.addEventListener('click', ()=> {
        const showing = pwd.type === 'text';
        pwd.type = showing ? 'password' : 'text';
        toggle.textContent = showing ? 'Show' : 'Hide';
        toggle.setAttribute('aria-pressed', (!showing).toString());
        pwd.focus();
      });
    }

    form.addEventListener('submit', (e)=> {
      e.preventDefault();
      if(!msg) return;
      msg.style.color = 'var(--muted)';
      if(!email || !email.value.trim() || !pwd || !pwd.value){
        msg.textContent = 'Please enter both email and password.';
        msg.style.color = '#9a2b2b';
        return;
      }
      msg.style.color = 'var(--muted)';
      msg.textContent = 'Signing in...';
      setTimeout(()=> {
        msg.style.color = 'var(--muted)';
        msg.textContent = 'Demo login accepted — integrate with backend to persist sessions.';
      }, 700);
    });

    if(openRegister){
      openRegister.addEventListener('click', (e)=> {
        e.preventDefault();
        alert('Open registration modal or go to registration page — demo placeholder.');
      });
    }

    const forgotLink = document.getElementById('forgotLink');
    if(forgotLink){
      forgotLink.addEventListener('click', (e)=>{
        e.preventDefault();
        alert('Password reset placeholder. Integrate with reset flow in backend.');
      });
    }

    if(email) email.focus();
  })();
});

// Local blog editor placeholder
function openNewPostEditor(){
  alert('Blog editor placeholder. Integrate with CMS or use localStorage for demos.');
}
