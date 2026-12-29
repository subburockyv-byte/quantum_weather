document.addEventListener('DOMContentLoaded', () => {
    const resultsView = document.getElementById('results-view');
    let mapInstance = null; // Leaflet map instance

    const DEFAULT_CITY = 'London';
    const urlParams = new URLSearchParams(window.location.search);
    const cityParam = urlParams.get('city');

    // Load city from URL if present, else wait for form input
    if (cityParam) loadDashboard(cityParam);

    const form = document.querySelector('form');
    form.addEventListener('submit', async (e) => {
        e.preventDefault(); // stop form from submitting normally
        const citySelect = form.querySelector('select[name="city"]');
        const selectedCity = citySelect.value;
        if (!selectedCity) return alert("Select a city first!");
        await loadDashboard(selectedCity);
    });

    async function loadDashboard(city) {
        resultsView.classList.remove('hidden');
        await new Promise(r => setTimeout(r, 50)); // allow DOM to render

        try {
            // --- GEOCODING ---
            const geoRes = await fetch(`https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1&language=en&format=json`);
            const geoData = await geoRes.json();
            if (!geoData.results || geoData.results.length === 0) {
                if (city !== DEFAULT_CITY) return loadDashboard(DEFAULT_CITY);
                return alert(`City "${city}" not found!`);
            }

            const { latitude, longitude, name, country } = geoData.results[0];

            // --- WEATHER DATA ---
            const weatherRes = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,relative_humidity_2m,is_day,precipitation,rain,showers,snowfall,weather_code,cloud_cover,pressure_msl,surface_pressure,wind_speed_10m&hourly=temperature_2m,relative_humidity_2m,rain,wind_speed_10m&daily=weather_code,temperature_2m_max,temperature_2m_min,sunrise,sunset,uv_index_max,precipitation_probability_max&timezone=auto`);
            const weatherData = await weatherRes.json();
            const current = weatherData.current;
            const daily = weatherData.daily;

            // --- THEME LOGIC ---
            const isDay = current.is_day === 1;
            const condition = getCondition(current.weather_code, isDay);
            setTheme(condition);

            // --- HEADER & STATS ---
            document.getElementById('city-name').textContent = `${name}, ${country}`;
            document.getElementById('current-temp').textContent = `${Math.round(current.temperature_2m)}°C`;
            document.getElementById('weather-desc').textContent = getWeatherDescription(current.weather_code);
            document.getElementById('high-low').textContent = `High: ${Math.round(daily.temperature_2m_max[0])}°C | Low: ${Math.round(daily.temperature_2m_min[0])}°C`;

            document.getElementById('uv-val').textContent = daily.uv_index_max[0];
            document.getElementById('wind-val').textContent = `${current.wind_speed_10m} km/h`;
            document.getElementById('humidity-val').textContent = `${current.relative_humidity_2m}%`;
            document.getElementById('visibility-val').textContent = "Unlimited";
            document.getElementById('pressure-val').textContent = `${Math.round(current.pressure_msl)} hPa`;

            const sunrise = new Date(daily.sunrise[0]).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const sunset = new Date(daily.sunset[0]).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            document.getElementById('sunrise-val').textContent = `Sunrise: ${sunrise}`;
            document.getElementById('sunset-val').textContent = sunset;

            // --- 7-DAY FORECAST ---
            renderForecast(daily);

            // --- MAP ---
            renderMap(latitude, longitude, name, current.temperature_2m);

            // --- CHARTS ---
            renderCharts(weatherData);

        } catch (err) {
            console.error(err);
            alert("Failed to fetch weather data. Check network or API.");
        }
    }

    // --- Helper Functions ---
    function getCondition(code, isDay) {
        if (code === 0 || code === 1) return isDay ? 'Sunny' : 'Night';
        if (code <= 3) return 'Partly Cloudy';
        if ((code >= 45 && code <= 48) || (code >= 51 && code <= 67) || (code >= 80 && code <= 99)) return 'Rainy';
        if (code >= 71 && code <= 77) return 'Rainy';
        return 'Night';
    }

    function setTheme(condition) {
        document.documentElement.className = '';
        const classes = {
            'Sunny': 'weather-sunny',
            'Rainy': 'weather-rainy',
            'Partly Cloudy': 'weather-partly-cloudy',
            'Night': 'weather-night'
        };
        document.documentElement.classList.add(classes[condition] || 'weather-night');

        if (condition === 'Rainy') {
            if (!document.querySelector('.rain-layer')) {
                const rain = document.createElement('div');
                rain.className = 'rain-layer';
                document.body.appendChild(rain);
            }
        } else {
            document.querySelector('.rain-layer')?.remove();
        }
    }

    function getWeatherDescription(code) {
        const codes = {
            0: "Clear Sky", 1: "Mainly Clear", 2: "Partly Cloudy", 3: "Overcast",
            45: "Fog", 48: "Depositing Rime Fog",
            51: "Light Drizzle", 53: "Moderate Drizzle", 55: "Dense Drizzle",
            61: "Slight Rain", 63: "Moderate Rain", 65: "Heavy Rain",
            71: "Slight Snow", 73: "Moderate Snow", 75: "Heavy Snow",
            80: "Slight Rain Showers", 81: "Moderate Rain Showers", 82: "Violent Rain Showers",
            95: "Thunderstorm", 96: "Thunderstorm with Hail", 99: "Heavy Thunderstorm"
        };
        return codes[code] || "Unknown";
    }

    function renderForecast(daily) {
        const container = document.getElementById('forecast-container');
        container.innerHTML = '';
        const days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
        for (let i = 0; i < 7; i++) {
            const date = new Date(daily.time[i]);
            const dayName = i===0 ? 'Today' : days[date.getDay()];
            const row = `
                <div class="day-forecast-row">
                    <span class="day-forecast-day">${dayName}</span>
                    <span class="day-forecast-icon">${getWeatherIcon(daily.weather_code[i])}</span>
                    <span class="day-forecast-low">${Math.round(daily.temperature_2m_min[i])}°</span>
                    <div class="day-forecast-bar-container">
                        <div class="day-forecast-bar" style="width:${daily.precipitation_probability_max[i]}%"></div>
                    </div>
                    <span class="day-forecast-high">${Math.round(daily.temperature_2m_max[i])}°</span>
                </div>
            `;
            container.innerHTML += row;
        }
    }

    function getWeatherIcon(code) {
        if (code <= 1) return '☀️';
        if (code <= 3) return '☁️';
        if (code <= 48) return '🌫️';
        if (code <= 67) return '🌧️';
        if (code <= 77) return '❄️';
        if (code > 90) return '⚡';
        return '🌥️';
    }

    function renderMap(lat, lon, city, temp) {
        if (!mapInstance) {
            mapInstance = L.map('map').setView([lat, lon], 10);
            L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
                subdomains: 'abcd',
                maxZoom: 19
            }).addTo(mapInstance);
        } else {
            mapInstance.setView([lat, lon], 10);
            mapInstance.eachLayer(layer => { if (layer instanceof L.Marker) layer.remove(); });
        }

        L.marker([lat, lon]).addTo(mapInstance)
         .bindPopup(`<b>${city}</b><br>${Math.round(temp)}°C`)
         .openPopup();
    }

    function renderCharts(weatherData) {
        const hourly = weatherData.hourly;
        const labels = hourly.time.slice(0,7).map(t => new Date(t).getHours() + ':00');
        const tempData = hourly.temperature_2m.slice(0,7);
        const humData = hourly.relative_humidity_2m.slice(0,7);
        const rainData = hourly.rain.slice(0,7);
        const windData = hourly.wind_speed_10m.slice(0,7);

        // Example: Temperature Chart
        const ctx = document.getElementById('tempChart').getContext('2d');
        if (window.tempChart) window.tempChart.destroy();
        window.tempChart = new Chart(ctx, {
            type:'line',
            data:{ labels, datasets:[{data: tempData, borderColor:'#fbbf24', tension:0.4, pointRadius:2}] },
            options:{ responsive:true, plugins:{legend:{display:false}}, scales:{x:{display:false},y:{display:false}} }
        });

        // Add other charts similarly...
    }
});
