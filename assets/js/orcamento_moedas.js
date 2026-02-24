// assets/js/orcamento_moedas.js - Mapeamento de moedas por país

const moedasPorPais = {
    '55': ['BRL'], // Brasil
    '1': ['USD'],  // EUA
    '52': ['MXN', 'USD'], // México
    '598': ['UYU', 'USD'], // Uruguai
    '54': ['ARS', 'USD'], // Argentina
    '56': ['CLP', 'USD'], // Chile
    '57': ['COP', 'USD'], // Colômbia
    '51': ['PEN', 'USD'], // Peru
    '595': ['PYG', 'USD'], // Paraguai
    '351': ['EUR', 'USD'], // Portugal
    '44': ['GBP', 'USD'], // Reino Unido
    '33': ['EUR', 'USD'], // França
    '49': ['EUR', 'USD'], // Alemanha
    '34': ['EUR', 'USD'], // Espanha
    '39': ['EUR', 'USD'],  // Itália
    '1809': ['DOP', 'USD'], // República Dominicana
    '507': ['PAB', 'USD'], // Panamá
    '506': ['CRC', 'USD'], // Costa Rica
    '503': ['USD'],        // El Salvador
    '502': ['GTQ', 'USD'], // Guatemala
    '504': ['HNL', 'USD'], // Honduras
    '505': ['NIO', 'USD']  // Nicarágua
};

const moedasGlobais = ['USD', 'EUR', 'BRL'];

function carregarMoedas(paisCodigo, moedaSelecionada = null) {
    const selectMoeda = document.getElementById('select_moeda');
    if (!selectMoeda) return;
    
    // Limpar opções
    selectMoeda.innerHTML = '';
    
    // Obter moedas específicas do país
    let moedas = [...(moedasPorPais[paisCodigo] || [])];
    
    // Adicionar moedas globais (evitando duplicatas)
    moedasGlobais.forEach(m => {
        if (!moedas.includes(m)) {
            moedas.push(m);
        }
    });
    
    // Fallback se vazio
    if (moedas.length === 0) moedas = ['USD', 'EUR'];
    
    moedas.forEach(function(moeda) {
        const option = document.createElement('option');
        option.value = moeda;
        option.text = moeda;
        
        if (moedaSelecionada && moedaSelecionada === moeda) {
            option.selected = true;
        } else if (!moedaSelecionada && moeda === 'BRL' && paisCodigo === '55') {
            option.selected = true;
        }
        
        selectMoeda.appendChild(option);
    });
}
