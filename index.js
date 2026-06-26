
  window.addEventListener("load", () => {
  const detalhe = document.getElementById("detalhes");

  if (true) {
      detalhe.open = true;

    detalhe.addEventListener("toggle", () => {
      localStorage.setItem("detailsAberto", detalhe.open);
    });
  }
});
document.querySelectorAll('.menu').forEach(menu => {
  const summary = menu.querySelector('summary');
  

  menu.addEventListener('mouseenter', () => {
    menu.setAttribute('open', '');
  });
  

  menu.addEventListener('mouseleave', () => {
    setTimeout(() => {
      if (!menu.matches(':focus-within') && !menu.hasAttribute('data-clicked')) {
        menu.removeAttribute('open');
      }
    }, 150);
  });
  

  summary.addEventListener('click', (e) => {
    e.stopPropagation();
    if (menu.hasAttribute('open')) {
      menu.setAttribute('data-clicked', 'true');
    }
  });
});
