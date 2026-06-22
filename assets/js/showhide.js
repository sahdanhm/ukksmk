function permissionCheck(value) {
  if (value == false) {
    document.getElementById('alert').style.display = 'block';
    document.body.style.overflow = 'hidden';
  }
}

function showAlert(idelement = 'alert') {
  document.querySelector(`#${idelement}`).style.display = 'block';
  setTimeout(() => {
    document.querySelector(`#${idelement}`).style.display = 'none';
  }, 3000);
}
