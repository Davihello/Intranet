document.addEventListener("DOMContentLoaded", function () {
    // Coordenadas (São João de Meriti - RJ)
    const latitude = -22.77;
    const longitude = -43.37;
    const cidade = "São João de Meriti - RJ";

    // Mensagens institucionais extras que passam no letreiro (edite como quiser)
    const avisosFixos = [
        "Bem-vindo à Intranet Institucional",
        "Mantenha seus dados e ramais atualizados"
    ];

    // Ícones SVG minimalistas em dourado
    const svgCalendario = `<svg class="wt-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`;
    const svgTermometro = `<svg class="wt-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/></svg>`;
    const svgSetaCima = `<svg class="wt-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="18 15 12 9 6 15"/></svg>`;
    const svgSetaBaixo = `<svg class="wt-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>`;

    // Cria a barra no topo
    const widget = document.createElement("div");
    widget.id = "widget-clima-topo";
    widget.innerHTML = `
        <div class="wt-esquerda">
            <span class="wt-data" id="wt-data">${svgCalendario} Carregando...</span>
            <span class="wt-relogio-destaque" id="wt-relogio">--<span class="wt-pisca">:</span>--<span class="wt-pisca">:</span>--</span>
        </div>

        <div class="wt-centro" title="Passe o mouse para pausar">
            <div class="wt-ticker-track" id="wt-ticker">
                <span class="wt-ticker-item">Carregando informações em tempo real...</span>
            </div>
        </div>

        <div class="wt-direita">
            <span class="wt-temp-badge" id="wt-temp-badge">${svgTermometro} --°C</span>
            <button type="button" class="wt-toggle" id="wt-toggle" title="Recolher barra" aria-label="Recolher barra">${svgSetaCima}</button>
        </div>
    `;

    document.body.prepend(widget);
    document.body.classList.add("com-barra-clima");

    // Botão de recolher/expandir
    const btnToggle = document.getElementById("wt-toggle");
    btnToggle.addEventListener("click", function () {
        const recolhido = widget.classList.toggle("wt-recolhido");
        document.body.classList.toggle("barra-clima-recolhida", recolhido);
        btnToggle.innerHTML = recolhido ? svgSetaBaixo : svgSetaCima;
        btnToggle.title = recolhido ? "Expandir barra" : "Recolher barra";
    });

    // Atualiza data e hora a cada segundo
    function atualizarRelogio() {
        const agora = new Date();
        const opcoesData = {
            weekday: "short",
            day: "2-digit",
            month: "short",
            year: "numeric"
        };
        const dataFormatada = agora.toLocaleDateString("pt-BR", opcoesData).replace(/\./g, "");
        const h = String(agora.getHours()).padStart(2, "0");
        const m = String(agora.getMinutes()).padStart(2, "0");
        const s = String(agora.getSeconds()).padStart(2, "0");

        const elData = document.getElementById("wt-data");
        const elRelogio = document.getElementById("wt-relogio");

        if (elData) {
            elData.innerHTML = `${svgCalendario} ${dataFormatada}`;
        }
        if (elRelogio) {
            elRelogio.innerHTML = `${h}<span class="wt-pisca">:</span>${m}<span class="wt-pisca">:</span>${s}`;
        }
    }

    atualizarRelogio();
    setInterval(atualizarRelogio, 1000);

    // Traduz o código do tempo (WMO)
    function traduzirClima(code) {
        const descricoes = {
            0: "Céu limpo",
            1: "Poucas nuvens",
            2: "Parcialmente nublado",
            3: "Nublado",
            45: "Neblina",
            48: "Nevoeiro",
            51: "Garoa leve",
            53: "Garoa moderada",
            55: "Garoa forte",
            61: "Chuva leve",
            63: "Chuva moderada",
            65: "Chuva forte",
            80: "Pancadas de chuva",
            81: "Pancadas moderadas",
            82: "Pancadas fortes",
            95: "Tempestade"
        };
        return descricoes[code] || "Tempo estável";
    }

    // Busca dados atuais + previsão do dia na API gratuita Open-Meteo
    const url = `https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max&timezone=America/Sao_Paulo`;

    function carregarClima() {
        fetch(url)
            .then(response => response.json())
            .then(data => {
                const atual = data.current;
                const diario = data.daily;

                const temp = Math.round(atual.temperature_2m);
                const sensacao = Math.round(atual.apparent_temperature);
                const umidade = atual.relative_humidity_2m;
                const vento = Math.round(atual.wind_speed_10m);
                const status = traduzirClima(atual.weather_code);
                const max = Math.round(diario.temperature_2m_max[0]);
                const min = Math.round(diario.temperature_2m_min[0]);
                const chuva = diario.precipitation_probability_max[0];

                const elBadge = document.getElementById("wt-temp-badge");
                if (elBadge) {
                    elBadge.innerHTML = `${svgTermometro} <strong>${temp}°C</strong>`;
                }

                // Monta os itens que vão passar no letreiro
                const itens = [
                    `${cidade}: ${status}`,
                    `Sensação térmica: ${sensacao}°C`,
                    `Mín: ${min}°C / Máx: ${max}°C`,
                    `Chance de chuva: ${chuva}%`,
                    `Umidade: ${umidade}%`,
                    `Vento: ${vento} km/h`,
                    ...avisosFixos
                ];

                const htmlItens = itens
                    .map(txt => `<span class="wt-ticker-item">${txt}</span><span class="wt-sep">◆</span>`)
                    .join("");

                const elTicker = document.getElementById("wt-ticker");
                if (elTicker) {
                    // Duplica o conteúdo para o loop contínuo não dar "salto"
                    elTicker.innerHTML = htmlItens + htmlItens;
                }
            })
            .catch(() => {
                const elBadge = document.getElementById("wt-temp-badge");
                const elTicker = document.getElementById("wt-ticker");
                if (elBadge) {
                    elBadge.innerHTML = `${svgTermometro} Offline`;
                }
                if (elTicker) {
                    const fallback = avisosFixos
                        .map(txt => `<span class="wt-ticker-item">${txt}</span><span class="wt-sep">◆</span>`)
                        .join("");
                    elTicker.innerHTML = fallback + fallback;
                }
            });
    }

    carregarClima();
    // Atualiza a cada 15 minutos
    setInterval(carregarClima, 15 * 60 * 1000);
});
