// assets/js/orcamento_estados.js - Mapeamento de estados por país
const estadosPorPais = {
    '55': [ // Brasil
        {v:'AC', n:'Acre'}, {v:'AL', n:'Alagoas'}, {v:'AP', n:'Amapá'}, {v:'AM', n:'Amazonas'},
        {v:'BA', n:'Bahia'}, {v:'CE', n:'Ceará'}, {v:'DF', n:'Distrito Federal'}, {v:'ES', n:'Espírito Santo'},
        {v:'GO', n:'Goiás'}, {v:'MA', n:'Maranhão'}, {v:'MT', n:'Mato Grosso'}, {v:'MS', n:'Mato Grosso do Sul'},
        {v:'MG', n:'Minas Gerais'}, {v:'PA', n:'Pará'}, {v:'PB', n:'Paraíba'}, {v:'PR', n:'Paraná'},
        {v:'PE', n:'Pernambuco'}, {v:'PI', n:'Piauí'}, {v:'RJ', n:'Rio de Janeiro'}, {v:'RN', n:'Rio Grande do Norte'},
        {v:'RS', n:'Rio Grande do Sul'}, {v:'RO', n:'Rondônia'}, {v:'RR', n:'Roraima'}, {v:'SC', n:'Santa Catarina'},
        {v:'SP', n:'São Paulo'}, {v:'SE', n:'Sergipe'}, {v:'TO', n:'Tocantins'}
    ],
    '1': [ // Estados Unidos
        {v:'AL', n:'Alabama'}, {v:'AK', n:'Alaska'}, {v:'AZ', n:'Arizona'}, {v:'AR', n:'Arkansas'},
        {v:'CA', n:'California'}, {v:'CO', n:'Colorado'}, {v:'CT', n:'Connecticut'}, {v:'DE', n:'Delaware'},
        {v:'FL', n:'Florida'}, {v:'GA', n:'Georgia'}, {v:'HI', n:'Hawaii'}, {v:'ID', n:'Idaho'},
        {v:'IL', n:'Illinois'}, {v:'IN', n:'Indiana'}, {v:'IA', n:'Iowa'}, {v:'KS', n:'Kansas'},
        {v:'KY', n:'Kentucky'}, {v:'LA', n:'Louisiana'}, {v:'ME', n:'Maine'}, {v:'MD', n:'Maryland'},
        {v:'MA', n:'Massachusetts'}, {v:'MI', n:'Michigan'}, {v:'MN', n:'Minnesota'}, {v:'MS', n:'Mississippi'},
        {v:'MO', n:'Missouri'}, {v:'MT', n:'Montana'}, {v:'NE', n:'Nebraska'}, {v:'NV', n:'Nevada'},
        {v:'NH', n:'New Hampshire'}, {v:'NJ', n:'New Jersey'}, {v:'NM', n:'New Mexico'}, {v:'NY', n:'New York'},
        {v:'NC', n:'North Carolina'}, {v:'ND', n:'North Dakota'}, {v:'OH', n:'Ohio'}, {v:'OK', n:'Oklahoma'},
        {v:'OR', n:'Oregon'}, {v:'PA', n:'Pennsylvania'}, {v:'RI', n:'Rhode Island'}, {v:'SC', n:'South Carolina'},
        {v:'SD', n:'South Dakota'}, {v:'TN', n:'Tennessee'}, {v:'TX', n:'Texas'}, {v:'UT', n:'Utah'},
        {v:'VT', n:'Vermont'}, {v:'VA', n:'Virginia'}, {v:'WA', n:'Washington'}, {v:'WV', n:'West Virginia'},
        {v:'WI', n:'Wisconsin'}, {v:'WY', n:'Wyoming'}, {v:'DC', n:'District of Columbia'}
    ],
    '52': [ // México
        {v:'AG', n:'Aguascalientes'}, {v:'BC', n:'Baja California'}, {v:'BS', n:'Baja California Sur'},
        {v:'CM', n:'Campeche'}, {v:'CS', n:'Chiapas'}, {v:'CH', n:'Chihuahua'}, {v:'DF', n:'Ciudad de México'},
        {v:'CO', n:'Coahuila'}, {v:'CL', n:'Colima'}, {v:'DG', n:'Durango'}, {v:'GT', n:'Guanajuato'},
        {v:'GR', n:'Guerrero'}, {v:'HG', n:'Hidalgo'}, {v:'JA', n:'Jalisco'}, {v:'ME', n:'México'},
        {v:'MI', n:'Michoacán'}, {v:'MO', n:'Morelos'}, {v:'NA', n:'Nayarit'}, {v:'NL', n:'Nuevo León'},
        {v:'OA', n:'Oaxaca'}, {v:'PU', n:'Puebla'}, {v:'QE', n:'Querétaro'}, {v:'QR', n:'Quintana Roo'},
        {v:'SL', n:'San Luis Potosí'}, {v:'SI', n:'Sinaloa'}, {v:'SO', n:'Sonora'}, {v:'TB', n:'Tabasco'},
        {v:'TM', n:'Tamaulipas'}, {v:'TL', n:'Tlaxcala'}, {v:'VE', n:'Veracruz'}, {v:'YU', n:'Yucatán'},
        {v:'ZA', n:'Zacatecas'}
    ],
    '54': [ // Argentina
        {v:'BA', n:'Buenos Aires'}, {v:'CABA', n:'Ciudad Autónoma de Buenos Aires'}, {v:'CT', n:'Catamarca'},
        {v:'CC', n:'Chaco'}, {v:'CH', n:'Chubut'}, {v:'CB', n:'Córdoba'}, {v:'CR', n:'Corrientes'},
        {v:'ER', n:'Entre Ríos'}, {v:'FO', n:'Formosa'}, {v:'JY', n:'Jujuy'}, {v:'LP', n:'La Pampa'},
        {v:'LR', n:'La Rioja'}, {v:'MZ', n:'Mendoza'}, {v:'MN', n:'Misiones'}, {v:'NE', n:'Neuquén'},
        {v:'RN', n:'Río Negro'}, {v:'SA', n:'Salta'}, {v:'SJ', n:'San Juan'}, {v:'SL', n:'San Luis'},
        {v:'SC', n:'Santa Cruz'}, {v:'SF', n:'Santa Fe'}, {v:'SE', n:'Santiago del Estero'},
        {v:'TF', n:'Tierra del Fuego'}, {v:'TU', n:'Tucumán'}
    ],
    '598': [ // Uruguai
        {v:'AR', n:'Artigas'}, {v:'CA', n:'Canelones'}, {v:'CL', n:'Cerro Largo'}, {v:'CO', n:'Colonia'},
        {v:'DU', n:'Durazno'}, {v:'FL', n:'Flores'}, {v:'FS', n:'Florida'}, {v:'LA', n:'Lavalleja'},
        {v:'MA', n:'Maldonado'}, {v:'MO', n:'Montevideo'}, {v:'PA', n:'Paysandú'}, {v:'RN', n:'Río Negro'},
        {v:'RI', n:'Rivera'}, {v:'RO', n:'Rocha'}, {v:'SA', n:'Salto'}, {v:'SJ', n:'San José'},
        {v:'SO', n:'Soriano'}, {v:'TA', n:'Tacuarembó'}, {v:'TT', n:'Treinta y Tres'}
    ],
    '56': [ // Chile
        {v:'AI', n:'Aysén'}, {v:'AN', n:'Antofagasta'}, {v:'AP', n:'Arica y Parinacota'}, {v:'AT', n:'Atacama'},
        {v:'BI', n:'Biobío'}, {v:'CO', n:'Coquimbo'}, {v:'LA', n:'Araucanía'}, {v:'LI', n:'O\'Higgins'},
        {v:'LL', n:'Los Lagos'}, {v:'LR', n:'Los Ríos'}, {v:'MA', n:'Magallanes'}, {v:'ML', n:'Maule'},
        {v:'NB', n:'Ñuble'}, {v:'RM', n:'Metropolitana'}, {v:'TA', n:'Tarapacá'}, {v:'VS', n:'Valparaíso'}
    ],
    '57': [ // Colômbia
        {v:'AM', n:'Amazonas'}, {v:'AN', n:'Antioquia'}, {v:'AR', n:'Arauca'}, {v:'AT', n:'Atlántico'},
        {v:'BO', n:'Bolívar'}, {v:'BY', n:'Boyacá'}, {v:'CL', n:'Caldas'}, {v:'CA', n:'Caquetá'},
        {v:'CS', n:'Casanare'}, {v:'CU', n:'Cauca'}, {v:'CE', n:'Cesar'}, {v:'CH', n:'Chocó'},
        {v:'CO', n:'Córdoba'}, {v:'CU', n:'Cundinamarca'}, {v:'GU', n:'Guainía'}, {v:'GV', n:'Guaviare'},
        {v:'HU', n:'Huila'}, {v:'LG', n:'La Guajira'}, {v:'MA', n:'Magdalena'}, {v:'ME', n:'Meta'},
        {v:'NA', n:'Nariño'}, {v:'NS', n:'Norte de Santander'}, {v:'PU', n:'Putumayo'}, {v:'QU', n:'Quindío'},
        {v:'RI', n:'Risaralda'}, {v:'SA', n:'San Andrés y Providencia'}, {v:'ST', n:'Santander'},
        {v:'SU', n:'Sucre'}, {v:'TO', n:'Tolima'}, {v:'VC', n:'Valle del Cauca'}, {v:'VA', n:'Vaupés'},
        {v:'VI', n:'Vichada'}
    ],
    '51': [ // Peru
        {v:'AM', n:'Amazonas'}, {v:'AN', n:'Ancash'}, {v:'AP', n:'Apurimac'}, {v:'AR', n:'Arequipa'},
        {v:'AY', n:'Ayacucho'}, {v:'CA', n:'Cajamarca'}, {v:'CU', n:'Cusco'}, {v:'HV', n:'Huancavelica'},
        {v:'HU', n:'Huanuco'}, {v:'IC', n:'Ica'}, {v:'JU', n:'Junin'}, {v:'LL', n:'La Libertad'},
        {v:'LA', n:'Lambayeque'}, {v:'LI', n:'Lima'}, {v:'LO', n:'Loreto'}, {v:'MD', n:'Madre de Dios'},
        {v:'MO', n:'Moquegua'}, {v:'PA', n:'Pasco'}, {v:'PI', n:'Piura'}, {v:'PU', n:'Puno'},
        {v:'SM', n:'San Martin'}, {v:'TA', n:'Tacna'}, {v:'TU', n:'Tumbes'}, {v:'UC', n:'Ucayali'}
    ],
    '595': [ // Paraguai
        {v:'AS', n:'Asunción'}, {v:'CN', n:'Concepción'}, {v:'SP', n:'San Pedro'}, {v:'CR', n:'Cordillera'},
        {v:'GU', n:'Guairá'}, {v:'CA', n:'Caaguazú'}, {v:'AZ', n:'Caazapá'}, {v:'IT', n:'Itapúa'},
        {v:'MI', n:'Misiones'}, {v:'PA', n:'Paraguarí'}, {v:'AP', n:'Alto Paraná'}, {v:'CE', n:'Central'},
        {v:'NE', n:'Ñeembucú'}, {v:'AM', n:'Amambay'}, {v:'CC', n:'Canindeyú'}, {v:'PH', n:'Presidente Hayes'},
        {v:'BO', n:'Boquerón'}, {v:'AP', n:'Alto Paraguay'}
    ],
    '1809': [ // República Dominicana
        {v:'DN', n:'Distrito Nacional'}, {v:'AZ', n:'Azua'}, {v:'BC', n:'Baoruco'}, {v:'BH', n:'Barahona'},
        {v:'DA', n:'Dajabón'}, {v:'DU', n:'Duarte'}, {v:'EL', n:'Elías Piña'}, {v:'EY', n:'El Seibo'},
        {v:'ES', n:'Espaillat'}, {v:'HM', n:'Hato Mayor'}, {v:'HN', n:'Hermanas Mirabal'}, {v:'IN', n:'Independencia'},
        {v:'LA', n:'La Altagracia'}, {v:'LR', n:'La Romana'}, {v:'LV', n:'La Vega'}, {v:'MT', n:'María Trinidad Sánchez'},
        {v:'MN', n:'Monseñor Nouel'}, {v:'MC', n:'Monte Cristi'}, {v:'MP', n:'Monte Plata'}, {v:'PN', n:'Pedernales'},
        {v:'PR', n:'Peravia'}, {v:'PP', n:'Puerto Plata'}, {v:'SA', n:'Samaná'}, {v:'SC', n:'San Cristóbal'},
        {v:'JO', n:'San José de Ocoa'}, {v:'JU', n:'San Juan'}, {v:'PM', n:'San Pedro de Macorís'}, {v:'SM', n:'Sánchez Ramírez'},
        {v:'ST', n:'Santiago'}, {v:'SR', n:'Santiago Rodríguez'}, {v:'VA', n:'Valverde'}, {v:'SD', n:'Santo Domingo'}
    ],
    '507': [ // Panamá
        {v:'BT', n:'Bocas del Toro'}, {v:'CH', n:'Chiriquí'}, {v:'CC', n:'Coclé'}, {v:'CL', n:'Colón'},
        {v:'DA', n:'Darién'}, {v:'HE', n:'Herrera'}, {v:'LS', n:'Los Santos'}, {v:'PA', n:'Panamá'},
        {v:'PO', n:'Panamá Oeste'}, {v:'VE', n:'Veraguas'}
    ],
    '506': [ // Costa Rica
        {v:'AL', n:'Alajuela'}, {v:'CA', n:'Cartago'}, {v:'GU', n:'Guanacaste'}, {v:'HE', n:'Heredia'},
        {v:'LI', n:'Limón'}, {v:'PU', n:'Puntarenas'}, {v:'SJ', n:'San José'}
    ],
    '503': [ // El Salvador
        {v:'AH', n:'Ahuachapán'}, {v:'CA', n:'Cabañas'}, {v:'CH', n:'Chalatenango'}, {v:'CU', n:'Cuscatlán'},
        {v:'LI', n:'La Libertad'}, {v:'PA', n:'La Paz'}, {v:'UN', n:'La Unión'}, {v:'MO', n:'Morazán'},
        {v:'SM', n:'San Miguel'}, {v:'SS', n:'San Salvador'}, {v:'SV', n:'San Vicente'}, {v:'SA', n:'Santa Ana'},
        {v:'SO', n:'Sonsonate'}, {v:'US', n:'Usulután'}
    ],
    '502': [ // Guatemala
        {v:'AV', n:'Alta Verapaz'}, {v:'BV', n:'Baja Verapaz'}, {v:'CM', n:'Chimaltenango'}, {v:'CQ', n:'Chiquimula'},
        {v:'EP', n:'El Progreso'}, {v:'ES', n:'Escuintla'}, {v:'GU', n:'Guatemala'}, {v:'HU', n:'Huehuetenango'},
        {v:'IZ', n:'Izabal'}, {v:'JA', n:'Jalapa'}, {v:'JU', n:'Jutiapa'}, {v:'PE', n:'Petén'},
        {v:'QZ', n:'Quetzaltenango'}, {v:'QC', n:'Quiché'}, {v:'RE', n:'Retalhuleu'}, {v:'SA', n:'Sacatepéquez'},
        {v:'SM', n:'San Marcos'}, {v:'SR', n:'Santa Rosa'}, {v:'SO', n:'Sololá'}, {v:'SU', n:'Suchitepéquez'},
        {v:'TO', n:'Totonicapán'}, {v:'ZA', n:'Zacapa'}
    ],
    '504': [ // Honduras
        {v:'AT', n:'Atlántida'}, {v:'CH', n:'Choluteca'}, {v:'CL', n:'Colón'}, {v:'CM', n:'Comayagua'},
        {v:'CO', n:'Copán'}, {v:'CR', n:'Cortés'}, {v:'EP', n:'El Paraíso'}, {v:'FM', n:'Francisco Morazán'},
        {v:'GD', n:'Gracias a Dios'}, {v:'IN', n:'Intibucá'}, {v:'IB', n:'Islas de la Bahía'}, {v:'LP', n:'La Paz'},
        {v:'LE', n:'Lempira'}, {v:'OC', n:'Ocotepeque'}, {v:'OL', n:'Olancho'}, {v:'SB', n:'Santa Bárbara'},
        {v:'VA', n:'Valle'}, {v:'YO', n:'Yoro'}
    ],
    '505': [ // Nicarágua
        {v:'BO', n:'Boaco'}, {v:'CA', n:'Carazo'}, {v:'CH', n:'Chinandega'}, {v:'CO', n:'Chontales'},
        {v:'ES', n:'Estelí'}, {v:'GR', n:'Granada'}, {v:'JI', n:'Jinotega'}, {v:'LE', n:'León'},
        {v:'MA', n:'Madriz'}, {v:'MN', n:'Managua'}, {v:'MS', n:'Masaya'}, {v:'MT', n:'Matagalpa'},
        {v:'NS', n:'Nueva Segovia'}, {v:'RS', n:'Río San Juan'}, {v:'RI', n:'Rivas'}, {v:'AN', n:'RACCN'},
        {v:'AS', n:'RACCS'}
    ]
};

function carregarEstados(paisCodigo, estadoSelecionado = null) {
    const selectEstado = document.getElementById('select_estado');
    if (!selectEstado) return;
    
    // Limpar opções
    selectEstado.innerHTML = '<option value="">Selecione...</option>';
    
    // Se o país tiver estados mapeados, usar
    const estados = estadosPorPais[paisCodigo];
    
    if (estados && estados.length > 0) {
        estados.forEach(function(est) {
            const option = document.createElement('option');
            option.value = est.v;
            option.text = est.n;
            if (estadoSelecionado && estadoSelecionado === est.v) {
                option.selected = true;
            }
            selectEstado.appendChild(option);
        });
    }
}
