(function () {
  'use strict';

  function showContactAlert(status) {
    if (status === 'sent') {
      Swal.fire({ icon: 'success', title: 'Pesan tersimpan', text: 'Terima kasih. Tim kami akan segera menghubungi Anda.', confirmButtonText: 'Tutup', confirmButtonColor: '#2454a6' });
    } else if (status === 'invalid' || status === 'failed') {
      Swal.fire({ icon: 'error', title: 'Pesan belum terkirim', text: status === 'invalid' ? 'Periksa kembali data yang wajib diisi.' : 'Pesan belum dapat disimpan. Silakan coba kembali.', confirmButtonText: 'Mengerti', confirmButtonColor: '#2454a6' });
    }
  }

  function showRegistrationAlert(status) {
    if (status === 'sent') {
      Swal.fire({ icon: 'success', title: 'Pendaftaran tersimpan', text: 'Pendaftaran sudah masuk ke database dan tim kami akan menghubungi Anda.', confirmButtonText: 'Tutup', confirmButtonColor: '#2454a6' });
    } else if (status === 'saved') {
      Swal.fire({ icon: 'warning', title: 'Pendaftaran tersimpan', text: 'Data masuk ke database, tetapi notifikasi email belum terkirim. Tim kami tetap dapat melihatnya di Pesan Masuk.', confirmButtonText: 'Mengerti', confirmButtonColor: '#2454a6' });
    } else if (status === 'invalid' || status === 'failed') {
      Swal.fire({ icon: 'error', title: 'Pendaftaran belum tersimpan', text: status === 'invalid' ? 'Periksa kembali data pendaftaran Anda.' : 'Pendaftaran belum dapat disimpan. Silakan coba kembali.', confirmButtonText: 'Mengerti', confirmButtonColor: '#2454a6' });
    }
  }

  var params = new URLSearchParams(window.location.search);
  var contactStatus = params.get('contact');
  var registrationStatus = params.get('registration');
  if (contactStatus || registrationStatus) {
    if (contactStatus) showContactAlert(contactStatus);
    if (registrationStatus) showRegistrationAlert(registrationStatus);
    params.delete('contact');
    params.delete('registration');
    var query = params.toString();
    window.history.replaceState({}, document.title, window.location.pathname + (query ? '?' + query : '') + window.location.hash);
  }
}());
