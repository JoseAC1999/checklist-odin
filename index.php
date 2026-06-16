<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>5 Preguntas para saber si tu empresa está lista para la IA — Ascanio.IA</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=DM+Sans:wght@300;400;500&display=swap');

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --black:   #0a0a0a;
    --dark:    #111111;
    --card:    #161616;
    --border:  #222222;
    --amber:   #e8c547;
    --amber2:  #c9a82e;
    --white:   #f0ece4;
    --muted:   #888880;
    --grain-opacity: 0.035;
  }

  html { background: var(--black); }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--black);
    color: var(--white);
    min-height: 100vh;
    -webkit-font-smoothing: antialiased;
  }

  /* ── Grain overlay ── */
  body::before {
    content: '';
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='1'/%3E%3C/svg%3E");
    opacity: var(--grain-opacity);
  }

  .page {
    position: relative; z-index: 1;
    max-width: 780px;
    margin: 0 auto;
    padding: 64px 48px 80px;
  }

  /* ── Header ── */
  .header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 72px;
    padding-bottom: 28px;
    border-bottom: 1px solid var(--border);
  }

  .logo {
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    font-size: 13px;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--amber);
  }

  .doc-label {
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--muted);
  }

  /* ── Hero ── */
  .hero { margin-bottom: 64px; }

  .hero-eyebrow {
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--amber);
    margin-bottom: 24px;
  }

  .hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(36px, 5vw, 56px);
    font-weight: 900;
    line-height: 1.07;
    color: var(--white);
    margin-bottom: 28px;
    letter-spacing: -0.01em;
  }

  .hero-title em {
    font-style: italic;
    color: var(--amber);
  }

  .hero-sub {
    font-size: 16px;
    line-height: 1.7;
    color: var(--muted);
    max-width: 560px;
  }

  /* ── Divider ── */
  .divider {
    width: 48px;
    height: 1px;
    background: var(--amber);
    margin: 48px 0;
  }

  /* ── Intro block ── */
  .intro {
    background: var(--card);
    border: 1px solid var(--border);
    border-left: 3px solid var(--amber);
    padding: 28px 32px;
    margin-bottom: 64px;
  }

  .intro p {
    font-size: 15px;
    line-height: 1.75;
    color: #c8c4bc;
  }

  .intro p + p { margin-top: 16px; }

  .intro strong { color: var(--white); font-weight: 500; }

  /* ── Section label ── */
  .section-label {
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--amber);
    margin-bottom: 40px;
  }

  /* ── Questions ── */
  .questions { margin-bottom: 64px; }

  .question {
    border-top: 1px solid var(--border);
    padding: 40px 0;
  }

  .question:last-child { border-bottom: 1px solid var(--border); }

  .q-number {
    font-family: 'Playfair Display', serif;
    font-size: 72px;
    font-weight: 900;
    color: var(--border);
    line-height: 1;
    margin-bottom: -8px;
    letter-spacing: -0.03em;
  }

  .q-area {
    font-size: 10px;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--amber);
    margin-bottom: 12px;
    font-weight: 500;
  }

  .q-title {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.3;
    color: var(--white);
    margin-bottom: 16px;
  }

  .q-body {
    font-size: 14px;
    line-height: 1.75;
    color: #a09c94;
    margin-bottom: 24px;
    max-width: 580px;
  }

  /* ── Answer options ── */
  .answers { display: flex; flex-direction: column; gap: 10px; }

  .answer {
    display: flex;
    align-items: center;
    gap: 14px;
    cursor: pointer;
    padding: 12px 16px;
    border: 1px solid transparent;
    transition: border-color 0.15s, background 0.15s;
  }

  .answer:hover {
    border-color: var(--border);
    background: rgba(255,255,255,0.02);
  }

  .answer input[type="radio"] { display: none; }

  .answer-dot {
    width: 16px; height: 16px;
    border: 1px solid var(--muted);
    border-radius: 50%;
    flex-shrink: 0;
    transition: border-color 0.15s, background 0.15s;
    position: relative;
  }

  .answer input[type="radio"]:checked ~ .answer-dot {
    border-color: var(--amber);
    background: var(--amber);
  }

  .answer input[type="radio"]:checked ~ .answer-dot::after {
    content: '';
    position: absolute; inset: 3px;
    border-radius: 50%;
    background: var(--black);
  }

  .answer-text {
    font-size: 14px;
    color: #b8b4ac;
    line-height: 1.5;
  }

  .answer-score {
    margin-left: auto;
    font-size: 11px;
    color: var(--border);
    font-weight: 500;
    letter-spacing: 0.05em;
    min-width: 20px;
    text-align: right;
  }

  /* ── CTA Result ── */
  .result-section {
    background: var(--card);
    border: 1px solid var(--border);
    padding: 48px;
    margin-bottom: 48px;
    display: none;
  }

  .result-section.visible { display: block; }

  .result-score-label {
    font-size: 11px;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 8px;
  }

  .result-score {
    font-family: 'Playfair Display', serif;
    font-size: 64px;
    font-weight: 900;
    line-height: 1;
    margin-bottom: 4px;
  }

  .result-score.low { color: #c9a82e; }
  .result-score.mid { color: var(--amber); }
  .result-score.high { color: #7ecba1; }

  .result-title {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 16px;
    color: var(--white);
  }

  .result-body {
    font-size: 14px;
    line-height: 1.75;
    color: #a09c94;
    margin-bottom: 32px;
  }

  .cta-btn {
    display: inline-block;
    background: var(--amber);
    color: var(--black);
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 16px 32px;
    text-decoration: none;
    transition: background 0.15s;
  }

  .cta-btn:hover { background: var(--amber2); }

  /* ── Assess button ── */
  .assess-wrap { text-align: center; margin-bottom: 48px; }

  .assess-btn {
    background: transparent;
    border: 1px solid var(--amber);
    color: var(--amber);
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    padding: 16px 40px;
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
  }

  .assess-btn:hover {
    background: var(--amber);
    color: var(--black);
  }

  /* ── Footer ── */
  .footer {
    padding-top: 40px;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
  }

  .footer-left .footer-logo {
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    font-size: 13px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--amber);
    margin-bottom: 8px;
  }

  .footer-left p {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.6;
  }

  .footer-right {
    font-size: 11px;
    color: var(--muted);
    text-align: right;
    letter-spacing: 0.05em;
  }

  /* ── Print ── */
  @media print {
    body::before { display: none; }
    .assess-wrap, .answers { display: none; }
    .result-section { display: block; border: 1px solid #ccc; }
    .page { padding: 32px; }
  }

  @media (max-width: 600px) {
    .page { padding: 32px 24px 56px; }
    .header { flex-direction: column; gap: 12px; }
    .footer { flex-direction: column; gap: 24px; }
    .result-section { padding: 32px 24px; }
    .q-number { font-size: 48px; }
  }
</style>
</head>
<body>
<div class="page">

  <!-- Header -->
  <header class="header">
    <div class="logo">Ascanio.IA</div>
    <div class="doc-label">Diagnóstico de preparación · 2026</div>
  </header>

  <!-- Hero -->
  <section class="hero">
    <p class="hero-eyebrow">Método ODIN — Herramienta de diagnóstico</p>
    <h1 class="hero-title">5 preguntas para saber si tu empresa está <em>lista</em> para la IA</h1>
    <p class="hero-sub">Antes de elegir herramienta, antes de contratar a nadie, antes de invertir un euro: responde esto con honestidad. Tarda menos de 3 minutos.</p>
  </section>

  <!-- Intro -->
  <div class="intro">
    <p>La mayoría de implementaciones de IA fracasan antes de empezar. No por la tecnología. Porque <strong>nadie diagnosticó el sistema real antes de tocarlo.</strong></p>
    <p>Este checklist está basado en el Método ODIN — el proceso que uso con empresas B2B para ordenar antes de automatizar. Si no puedes responder estas preguntas con claridad, la IA no va a ayudarte. Va a <strong>acelerar el desorden que ya existe.</strong></p>
  </div>

  <div class="divider"></div>

  <!-- Questions -->
  <p class="section-label">Las 5 preguntas</p>

  <div class="questions" id="questionsBlock">

    <!-- Q1 -->
    <div class="question">
      <div class="q-number">01</div>
      <p class="q-area">Procesos &amp; Operativa</p>
      <h2 class="q-title">¿Sabes con exactitud dónde se para el trabajo en tu empresa?</h2>
      <p class="q-body">No dónde debería pararse. Dónde se para de verdad. Qué tarea llega tarde, quién la retiene, qué información falta. Si nadie puede explicarlo con detalle, el problema no es de herramienta.</p>
      <div class="answers">
        <label class="answer"><input type="radio" name="q1" value="0"><span class="answer-dot"></span><span class="answer-text">No tenemos eso mapeado — funcionamos por inercia</span><span class="answer-score">0</span></label>
        <label class="answer"><input type="radio" name="q1" value="1"><span class="answer-dot"></span><span class="answer-text">Tenemos una idea aproximada pero nadie lo ha documentado</span><span class="answer-score">1</span></label>
        <label class="answer"><input type="radio" name="q1" value="2"><span class="answer-dot"></span><span class="answer-text">Sabemos los cuellos de botella principales y quién los genera</span><span class="answer-score">2</span></label>
        <label class="answer"><input type="radio" name="q1" value="3"><span class="answer-dot"></span><span class="answer-text">Tenemos el flujo documentado, los puntos de fricción identificados y criterios claros</span><span class="answer-score">3</span></label>
      </div>
    </div>

    <!-- Q2 -->
    <div class="question">
      <div class="q-number">02</div>
      <p class="q-area">Decisiones &amp; Criterio</p>
      <h2 class="q-title">¿Cuántas decisiones importantes dependen de que alguien se acuerde de algo?</h2>
      <p class="q-body">Si cuando falta una persona concreta se paran tres procesos, no tienes un sistema. Tienes dependencia operativa disfrazada de normalidad. La IA no puede sustituir criterio que nunca se escribió.</p>
      <div class="answers">
        <label class="answer"><input type="radio" name="q2" value="0"><span class="answer-dot"></span><span class="answer-text">Muchas — hay personas que son cuellos de botella críticos e irremplazables</span><span class="answer-score">0</span></label>
        <label class="answer"><input type="radio" name="q2" value="1"><span class="answer-dot"></span><span class="answer-text">Algunas áreas dependen demasiado de personas específicas</span><span class="answer-score">1</span></label>
        <label class="answer"><input type="radio" name="q2" value="2"><span class="answer-dot"></span><span class="answer-text">Lo hemos reducido pero quedan dependencias sin resolver</span><span class="answer-score">2</span></label>
        <label class="answer"><input type="radio" name="q2" value="3"><span class="answer-dot"></span><span class="answer-text">El criterio está documentado y cualquier persona del equipo puede aplicarlo</span><span class="answer-score">3</span></label>
      </div>
    </div>

    <!-- Q3 -->
    <div class="question">
      <div class="q-number">03</div>
      <p class="q-area">Datos &amp; Información</p>
      <h2 class="q-title">¿Dónde vive la información clave de tu empresa y quién puede acceder a ella?</h2>
      <p class="q-body">Si el tono de la empresa vive en un chat, el contrato en el correo personal de alguien y el procedimiento en la cabeza del fundador, la IA va a reproducir ese desorden. Escala lo que hay. Para bien y para mal.</p>
      <div class="answers">
        <label class="answer"><input type="radio" name="q3" value="0"><span class="answer-dot"></span><span class="answer-text">Dispersa entre correos, chats, carpetas locales y memoria de personas</span><span class="answer-score">0</span></label>
        <label class="answer"><input type="radio" name="q3" value="1"><span class="answer-dot"></span><span class="answer-text">Parcialmente centralizada, pero sin estructura ni control de accesos</span><span class="answer-score">1</span></label>
        <label class="answer"><input type="radio" name="q3" value="2"><span class="answer-dot"></span><span class="answer-text">Centralizada en herramientas comunes, con accesos básicos definidos</span><span class="answer-score">2</span></label>
        <label class="answer"><input type="radio" name="q3" value="3"><span class="answer-dot"></span><span class="answer-text">Estructurada, accesible por rol, con trazabilidad y sin dependencia personal</span><span class="answer-score">3</span></label>
      </div>
    </div>

    <!-- Q4 -->
    <div class="question">
      <div class="q-number">04</div>
      <p class="q-area">Prioridad &amp; Enfoque</p>
      <h2 class="q-title">¿Tienes claro qué problema concreto quieres resolver primero con IA?</h2>
      <p class="q-body">No "ser más eficientes". No "aprovechar la IA". Un problema específico con un impacto medible. Si la respuesta es vaga, cualquier implementación va a ser vaga también.</p>
      <div class="answers">
        <label class="answer"><input type="radio" name="q4" value="0"><span class="answer-dot"></span><span class="answer-text">No — queremos implementar IA porque el mercado lo exige</span><span class="answer-score">0</span></label>
        <label class="answer"><input type="radio" name="q4" value="1"><span class="answer-dot"></span><span class="answer-text">Tenemos ideas generales pero sin priorizar ni definir el impacto</span><span class="answer-score">1</span></label>
        <label class="answer"><input type="radio" name="q4" value="2"><span class="answer-dot"></span><span class="answer-text">Hay 2-3 áreas identificadas pero no sabemos cuál atacar primero</span><span class="answer-score">2</span></label>
        <label class="answer"><input type="radio" name="q4" value="3"><span class="answer-dot"></span><span class="answer-text">Sí — problema definido, impacto estimado y responsable asignado</span><span class="answer-score">3</span></label>
      </div>
    </div>

    <!-- Q5 -->
    <div class="question">
      <div class="q-number">05</div>
      <p class="q-area">Riesgo &amp; Control</p>
      <h2 class="q-title">¿Sabes qué pasa si algo falla después de automatizarlo?</h2>
      <p class="q-body">Una implementación sin plan de control no es una mejora. Es un riesgo nuevo. ¿Quién detecta el error? ¿Quién lo corrige? ¿Hay forma de revertir? Si no tienes respuesta, la automatización puede costar más de lo que ahorra.</p>
      <div class="answers">
        <label class="answer"><input type="radio" name="q5" value="0"><span class="answer-dot"></span><span class="answer-text">No lo hemos pensado — si funciona, genial</span><span class="answer-score">0</span></label>
        <label class="answer"><input type="radio" name="q5" value="1"><span class="answer-dot"></span><span class="answer-text">Tenemos cierta supervisión pero sin protocolo definido</span><span class="answer-score">1</span></label>
        <label class="answer"><input type="radio" name="q5" value="2"><span class="answer-dot"></span><span class="answer-text">Hay un responsable y revisiones periódicas, aunque informales</span><span class="answer-score">2</span></label>
        <label class="answer"><input type="radio" name="q5" value="3"><span class="answer-dot"></span><span class="answer-text">Protocolo documentado: quién monitoriza, qué alerta, cómo revertir</span><span class="answer-score">3</span></label>
      </div>
    </div>

  </div>

  <!-- Calculate button -->
  <div class="assess-wrap">
    <button class="assess-btn" onclick="calcResult()">Ver mi diagnóstico →</button>
  </div>

  <!-- Result block -->
  <div class="result-section" id="resultBlock">
    <p class="result-score-label">Tu puntuación</p>
    <div class="result-score" id="resultScore">—</div>
    <h3 class="result-title" id="resultTitle"></h3>
    <p class="result-body" id="resultBody"></p>
    <a href="https://ascanio-llamada0.vercel.app" class="cta-btn" target="_blank">Hablar con Jose →</a>
  </div>

  <div class="divider"></div>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-left">
      <div class="footer-logo">Ascanio.IA</div>
      <p>Diagnóstico Growth, Operaciones,<br>IA &amp; Ciberseguridad · Método ODIN</p>
    </div>
    <div class="footer-right">
      ascanio-llamada0.vercel.app<br>
      © 2026
    </div>
  </footer>

</div>

<script>
function calcResult() {
  const qs = ['q1','q2','q3','q4','q5'];
  let total = 0;
  let answered = 0;

  for (const q of qs) {
    const sel = document.querySelector(`input[name="${q}"]:checked`);
    if (sel) { total += parseInt(sel.value); answered++; }
  }

  if (answered < 5) {
    alert('Responde las 5 preguntas para ver tu diagnóstico.');
    return;
  }

  const score = document.getElementById('resultScore');
  const title = document.getElementById('resultTitle');
  const body  = document.getElementById('resultBody');
  const block = document.getElementById('resultBlock');

  score.textContent = `${total}/15`;

  if (total <= 4) {
    score.className = 'result-score low';
    title.textContent = 'Todavía no es el momento de implementar IA.';
    body.textContent = 'Tu empresa tiene dependencias críticas, información dispersa o procesos sin documentar. Si implementas IA ahora, no vas a ahorrar trabajo — vas a acelerar el desorden que ya existe. El primer paso no es elegir herramienta. Es ordenar. Podemos hablar sobre cómo hacer ese trabajo previo de forma estructurada.';
  } else if (total <= 9) {
    score.className = 'result-score mid';
    title.textContent = 'Hay base, pero la implementación necesita orden primero.';
    body.textContent = 'Tienes conciencia del problema y algunas estructuras en pie, pero hay fricciones sin resolver que van a limitar cualquier implementación. El diagnóstico te va a ayudar a saber exactamente qué ordenar antes de invertir en IA, y por dónde empezar para que el impacto sea real.';
  } else {
    score.className = 'result-score high';
    title.textContent = 'Tienes base sólida. Es momento de implementar con criterio.';
    body.textContent = 'Tu empresa ha trabajado el orden interno. Ahora la IA puede ser una palanca real, no un parche. El siguiente paso es identificar qué automatizar primero para que el impacto sea medible desde el primer mes. Una llamada de diagnóstico puede dejarte el roadmap claro en menos de una semana.';
  }

  block.classList.add('visible');
  block.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>
</body>
</html>
