document.addEventListener("DOMContentLoaded", function () {
    // Coordenadas (São João de Meriti - RJ)
    // Altere se a unidade estiver em outra cidade
    const latitude = -22.77;
    const longitude = -43.37;
    const cidade = "São João de Meriti - RJ";

    // Cria a barra no topo do site
    const widget = document.createElement("div");
    widget.id = "widget-clima-topo";
    widget.innerHTML = `
        <div class="wt-esquerda">
            <span class="wt-data-hora" id="wt-data-hora">Carregando data e hora...</span>
        </div>
        <div class="wt-direita" id="wt-clima-dados">
            <span class="wt-loading">Carregando tempo...</span>
        </div>
    `;

    // Insere no início do <body> para ficar na parte superior
    document.body.prepend(widget);
    document.body.classList.add("com-barra-clima");

    // Atualiza data e hora a cada segundo
    function atualizarRelogio() {
        const agora = new Date();
        const opcoesData = {
            weekday: "short",
            day: "2-digit",
            month: "short",
            year: "numeric"
        };
        const dataFormatada = agora.toLocaleDateString("pt-BR", opcoesData).replace(".", "");
        const horaFormatada = agora.toLocaleTimeString("pt-BR", {
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit"
        });

        const elRelogio = document.getElementById("wt-data-hora");
        if (elRelogio) {
            elRelogio.innerHTML = `<span class="wt-data">📅 ${dataFormatada}</span> <span class="wt-relogio-destaque">${horaFormatada}</span>`;
        }
    }

    atualizarRelogio();
    setInterval(atualizarRelogio, 1000);

    // Traduz o código do tempo (WMO)
    function traduzirClima(code, isDay) {
        const icones = {
            0: isDay ? "☀️ Limpo" : "🌙 Limpo",
            1: isDay ? "🌤️ Poucas nuvens" : "☁️ Poucas nuvens",
            2: "⛅ Parcialmente nublado",
            3: "☁️ Nublado",
            45: "🌫️ Neblina",
            48: "🌫️ Nevoeiro",
            51: "🌦️ Garoa leve",
            53: "🌦️ Garoa moderada",
            55: "🌧️ Garoa forte",
            61: "🌧️ Chuva leve",
            63: "🌧️ Chuva moderada",
            65: "⛈️ Chuva forte",
            80: "🌦️ Pancadas de chuva",
            81: "🌧️ Pancadas moderadas",
            82: "⛈️ Pancadas fortes",
            95: "⛈️ Tempestade"
        };
        return icones[code] || "🌡️ Tempo";
    }

    // Busca dados completos na API gratuita Open-Meteo
    const url = `https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,relative_humidity_2m,apparent_temperature,is_day,weather_code,wind_speed_10m&timezone=America/Sao_Paulo`;

    function carregarClima() {
        fetch(url)
            .then(response => response.json())
            .then(data => {
                const atual = data.current;
                const temp = Math.round(atual.temperature_2m);
                const sensacao = Math.round(atual.apparent_temperature);
                const umidade = atual.relative_humidity_2m;
                const vento = Math.round(atual.wind_speed_10m);
                const status = traduzirClima(atual.weather_code, atual.is_day);

                const elClima = document.getElementById("wt-clima-dados");
                if (elClima) {
                    elClima.innerHTML = `
                        <span class="wt-item wt-destaque">${status} <strong>${temp}°C</strong></span>
                        <span class="wt-sep">|</span>
                        <span class="wt-item">Sensação: ${sensacao}°C</span>
                        <span class="wt-sep">|</span>
                        <span class="wt-item">Umidade: ${umidade}%</span>
                        <span class="wt-sep">|</span>
                        <span class="wt-item">Vento: ${vento} km/h</span>
                        <span class="wt-sep">|</span>
                        <span class="wt-item wt-cidade">${cidade}</span>
                    `;
                }
            })
            .catch(() => {
                const elClima = document.getElementById("wt-clima-dados");
                if (elClima) {
                    elClima.innerHTML = `<span class="wt-loading">Clima indisponível</span>`;
                }
            });
    }

    carregarClima();
    // Atualiza os dados do clima automaticamente a cada 15 minutos
    setInterval(carregarClima, 15 * 60 * 1000);
});
