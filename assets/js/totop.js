var btntotop = document.getElementById('btn-back-to-top');
btntotop.style.display = 'none';
window.onscroll = function () {
  showScrolltoTop();
};

function showScrolltoTop() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    btntotop.style.display = 'block';
  } else {
    btntotop.style.display = 'none';
  }
}

function toTop() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}
