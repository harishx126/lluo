  window.toggleCardx = function (show, language = null) {
    const card = document.getElementById('cardx');
    const subtitle = card.querySelector('.cardx-subtitle');

    // Update subtitle text
    subtitle.textContent = language ? language : "undefined";

    // Toggle display
    card.style.display = show ? "block" : "none";
  };