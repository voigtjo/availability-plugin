jQuery(document).ready(function ($) {

  // 👉 Nur im Adminbereich aktivieren (anhand .availability-admin)
  const isAdmin = $('.availability-admin').length > 0;
  if (isAdmin) {
    
    // 🔁 Status toggeln per Klick (nur Admin!)
    $('.vk-day').on('click', function (e) {
      console.log('Klick erkannt (Admin-Modus)');

      if ($(e.target).hasClass('day-note')) return;

      const el = $(this);
      if (el.hasClass('vk-past')) return;

      const date = el.data('date');
      const isRuhetag = el.find('.status-text').text().trim() === 'Ruhetag';
      if (!date || isRuhetag) return;

      const wasClosed = el.hasClass('vk-unavailable');
      const newStatus = wasClosed ? 'available' : 'closed';

      // 📨 AJAX speichern
      $.post(acal_ajax.ajax_url, {
        action: 'acal_save_status',
        nonce: acal_ajax.nonce,
        date: date,
        status: newStatus
      }, function(response) {
        console.log('✅ AJAX erfolgreich:', response);

        // 💚 Haken als visuelle Rückmeldung
        el.find('.save-check').remove(); // falls schon vorhanden
        el.append('<span class="save-check">✔</span>');

        // Kurzzeitig grün umranden
        el.css('box-shadow', '0 0 0 2px #28a745');
        setTimeout(() => el.css('box-shadow', ''), 1500);

        // 🔄 Klassen umschalten
        el.removeClass('vk-available vk-unavailable');
        el.addClass(newStatus === 'closed' ? 'vk-unavailable' : 'vk-available');

        // Status-Text aktualisieren
        el.find('.status-text').text(newStatus === 'closed' ? 'geschlossen' : 'offen');

        console.log('Status geändert auf:', newStatus);
      });
    });

    // 💬 Mitteilung speichern beim Verlassen des Feldes
    $('.day-note').on('change blur', function () {
      const el = $(this);
      const container = el.closest('.vk-day');
      if (container.hasClass('vk-past')) return;

      const date = el.data('date');
      const note = el.val();
      if (!date) return;

      $.post(acal_ajax.ajax_url, {
        action: 'acal_save_note',
        nonce: acal_ajax.nonce,
        date: date,
        note: note
      });
    });

  } else {
    // ❌ Im Frontend: keine Events aktivieren
    console.log('Frontend-Modus erkannt – keine Klickfunktionen aktiv.');
  }

  // 🧪 Skript geladen
  console.log('ACAL script.js geladen');
});
