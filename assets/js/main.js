// Optimized JavaScript for Cinema Booking System
document.addEventListener('DOMContentLoaded',function(){
// Movie card hover effects
document.querySelectorAll('.movie-card').forEach(card=>{
card.addEventListener('mouseenter',function(){this.style.transform='translateY(-10px) scale(1.02)'});
card.addEventListener('mouseleave',function(){this.style.transform='translateY(0) scale(1)'})
});
// Icon click effects
document.querySelectorAll('.movie-card__icon').forEach(icon=>{
icon.addEventListener('click',function(e){
e.stopPropagation();
this.style.transform='scale(1.2)';
setTimeout(()=>{this.style.transform='scale(1)'},200)
})
});
// Form validation
const forms=document.querySelectorAll('form');
forms.forEach(form=>{
form.addEventListener('submit',function(e){
const requiredFields=form.querySelectorAll('[required]');
let isValid=true;
requiredFields.forEach(field=>{
if(!field.value.trim()){
field.classList.add('is-invalid');
isValid=false
}else{
field.classList.remove('is-invalid')
}
});
if(!isValid){
e.preventDefault();
showAlert('Mohon lengkapi semua field yang diperlukan','danger')
}
})
});
// Alert system
function showAlert(message,type='info'){
const alertDiv=document.createElement('div');
alertDiv.className=`alert alert-${type} alert-dismissible fade show`;
alertDiv.innerHTML=`${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
const container=document.querySelector('.content')||document.body;
container.insertBefore(alertDiv,container.firstChild);
setTimeout(()=>{alertDiv.remove()},5000)
}
// Lazy loading for images
const images=document.querySelectorAll('img[data-src]');
const imageObserver=new IntersectionObserver((entries,observer)=>{
entries.forEach(entry=>{
if(entry.isIntersecting){
const img=entry.target;
img.src=img.dataset.src;
img.classList.remove('lazy');
observer.unobserve(img)
}
})
});
images.forEach(img=>imageObserver.observe(img));
// Sidebar toggle for mobile
const sidebarToggle=document.getElementById('sidebarToggle');
const sidebar=document.querySelector('.sidebar');
if(sidebarToggle&&sidebar){
sidebarToggle.addEventListener('click',()=>{
sidebar.classList.toggle('show')
})
}
// Auto-hide alerts
setTimeout(()=>{
document.querySelectorAll('.alert').forEach(alert=>{
if(!alert.querySelector('.btn-close')){
alert.style.opacity='0';
setTimeout(()=>alert.remove(),300)
}
})
},3000);
// Performance: Debounce function
function debounce(func,wait){
let timeout;
return function executedFunction(...args){
const later=()=>{
clearTimeout(timeout);
func(...args)
};
clearTimeout(timeout);
timeout=setTimeout(later,wait)
}
}
// Search functionality with debounce
const searchInput=document.querySelector('#search');
if(searchInput){
searchInput.addEventListener('input',debounce(function(e){
const searchTerm=e.target.value.toLowerCase();
const movieCards=document.querySelectorAll('.movie-card');
movieCards.forEach(card=>{
const title=card.querySelector('.movie-card__title').textContent.toLowerCase();
const genre=card.querySelector('.movie-card__info').textContent.toLowerCase();
if(title.includes(searchTerm)||genre.includes(searchTerm)){
card.style.display='block'
}else{
card.style.display='none'
}
})
},300))
}
// Cache management
const cache=new Map();
function getCachedData(key){
const cached=cache.get(key);
if(cached&&Date.now()-cached.timestamp<300000){
return cached.data
}
return null
}
function setCachedData(key,data){
cache.set(key,{data:data,timestamp:Date.now()})
}
// Expose utility functions globally
window.showAlert=showAlert;
window.getCachedData=getCachedData;
window.setCachedData=setCachedData
});