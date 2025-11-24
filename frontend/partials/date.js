// Fungsi update waktu
function updateDateTime() {
  const now = new Date();
  const optionsDate = {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  };
  const date = now.toLocaleDateString('id-ID', optionsDate);
  const time = now.toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
  });
  document.getElementById('datetime').innerText = `${date} • ${time}`;
}
updateDateTime();
setInterval(updateDateTime, 1000);
