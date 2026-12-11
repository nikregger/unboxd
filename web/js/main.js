// Vor dem Löschen nachfragen
document.querySelectorAll('.js-loeschen').forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (!confirm('Produkt wirklich löschen?')) {
      event.preventDefault();
    }
  });
});

// Tabelle beim Tippen filtern
var suche = document.getElementById('suche');
if (suche) {
  suche.addEventListener('input', function () {
    var text = suche.value.toLowerCase();
    var zeilen = document.querySelectorAll('#' + suche.dataset.tabelle + ' tr');
    zeilen.forEach(function (zeile, i) {
      if (i === 0) return; // Kopfzeile immer zeigen
      zeile.style.display = zeile.textContent.toLowerCase().includes(text) ? '' : 'none';
    });
  });
}

// Aktive Seite in der Navigation markieren
var seite = location.pathname.split('/').pop() || 'index.php';
document.querySelectorAll('nav a').forEach(function (link) {
  if (link.getAttribute('href') === seite && !link.classList.contains('btn')) {
    link.classList.add('aktiv');
  }
});
