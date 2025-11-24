// <!-- Script for Real-Time Date and Time -->
                        // Fungsi update waktu
                        function updateDateTime() {
                            const now = new Date();
                            const optionsDate = {
                                weekday: 'long',
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            };
                            const date = now.toLocaleDateString('id-ID', optionsDate);
                            const time = now.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit'
                            });
                            document.getElementById('datetime').innerText = `${date} • ${time}`;
                        }
                        updateDateTime();
                        setInterval(updateDateTime, 1000);

                        // Fungsi ambil data cuaca dari Open-Meteo
                        async function fetchWeather() {
                            const lat = -7.7956; // Yogyakarta latitude
                            const lon = 110.3695; // longitude
                            const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true&hourly=temperature_2m,cloudcover,windspeed_10m,relativehumidity_2m`;
                            try {
                                const res = await fetch(url);
                                const data = await res.json();
                                // console.log(data);
                                // Ambil data cuaca saat ini
                                const cw = data.current_weather;
                                const temperature = cw.temperature; // derajat C
                                const windspeed = cw.windspeed;
                                const time = cw.time;

                                // Update elemen di HTML
                                document.getElementById('temperature').innerText = `${temperature.toFixed(0)}°C`;
                                document.getElementById('weather-summary').innerText = `Now`;
                                document.getElementById('wind-speed').innerText = `${windspeed} m/s`;

                                // Ambil kelembapan, cloud cover dari hourly (pada waktu terdekat)
                                const indexNow = data.hourly.time.findIndex(t => t === cw.time);
                                if (indexNow !== -1) {
                                    const humidity = data.hourly.relativehumidity_2m[indexNow];
                                    const cloudcover = data.hourly.cloudcover[indexNow];
                                    document.getElementById('humidity').innerText = `${humidity}%`;
                                    document.getElementById('cloud-cover').innerText = `${cloudcover}%`;
                                }

                                // Bisa tambahkan pressure jika API mendukung, atau sumber lain

                                // Forecast jam-jam mendatang (contoh: 4 jam ke depan)
                                const forecastArea = document.getElementById('hourly-forecast');
                                forecastArea.innerHTML = ''; // bersihkan dulu
                                const nextHours = 4;
                                for (let i = 1; i <= nextHours; i++) {
                                    const t = data.hourly.time[indexNow + i];
                                    const temp = data.hourly.temperature_2m[indexNow + i];
                                    if (!t || temp === undefined) continue;
                                    const hour = new Date(t).toLocaleTimeString('id-ID', {
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    });
                                    const li = document.createElement('li');
                                    li.className = 'col';
                                    li.innerHTML = `
          <span>${hour}</span>
          <h3 class="mb-0 fs-6 lh-base">${temp.toFixed(0)}°C</h3>
        `;
                                    forecastArea.append(li);
                                }

                            } catch (err) {
                                console.error('Gagal ambil cuaca:', err);
                            }
                        }

                        // Jalankan fetch cuaca saat load + interval (misalnya tiap 10 menit)
                        fetchWeather();
                        setInterval(fetchWeather, 10 * 60 * 1000); // 10 menit
  
