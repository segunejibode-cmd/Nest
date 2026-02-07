
function arrowChange(button){
  button.nextElementSibling.classList.toggle('show')
  button.classList.toggle('rotate')
  

}
function showForm(formId){
  document.querySelectorAll(".form-con").forEach(form => form.classList.remove('active'));
  document.getElementById(formId).classList.add('active');
}