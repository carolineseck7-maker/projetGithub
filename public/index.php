<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Coucou les jolies nanas du monde</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caprasimo&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #ffd3e2;
    --ink: #3d0a2a;
    --pop: #ff3d8b;
    --soft: rgba(61, 10, 42, .08);
    --display: "Caprasimo", "Georgia", serif;
    --body: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
  }
  * { box-sizing: border-box; margin: 0; }
  html, body { min-height: 100%; }
  body {
    font-family: var(--body);
    color: var(--ink);
    background: var(--bg);
    transition: background-color .8s ease;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    overflow-x: hidden;
  }

  header {
    padding: 1.5rem clamp(1.25rem, 4vw, 3rem);
    font-weight: 700;
    font-size: 1rem;
  }

  main {
    flex: 1;
    display: grid;
    place-items: center;
    text-align: center;
    padding: 2rem clamp(1.25rem, 4vw, 3rem) 3rem;
  }
  .hero { max-width: 62rem; width: 100%; }

  .lead {
    font-size: clamp(1.1rem, 2.4vw, 1.5rem);
    font-weight: 500;
    margin-bottom: .5rem;
  }

  .greet {
    font-family: var(--display);
    font-size: clamp(4rem, 17vw, 12rem);
    line-height: 1;
    letter-spacing: -.01em;
    min-height: 1.15em;
    padding: .05em 0;
    cursor: default;
  }
  .greet span { display: inline-block; }
  .greet.swap span { animation: pop .5s cubic-bezier(.2, 1.4, .4, 1); }
  @keyframes pop {
    from { transform: translateY(.25em) scale(.92); opacity: 0; }
    to   { transform: none; opacity: 1; }
  }

  .lang {
    font-weight: 500;
    min-height: 1.5em;
    margin-top: .25rem;
    opacity: .75;
  }

  .message {
    max-width: 34rem;
    margin: 1.75rem auto 0;
    font-size: 1.15rem;
    line-height: 1.6;
  }

  .kiss {
    margin-top: 1.75rem;
    font: inherit;
    font-weight: 700;
    font-size: 1.1rem;
    color: #fff;
    background: var(--pop);
    border: 0;
    border-radius: 999px;
    padding: .9rem 1.8rem;
    cursor: pointer;
    box-shadow: 0 6px 0 var(--ink);
    transition: transform .12s ease, box-shadow .12s ease;
  }
  .kiss:hover { transform: translateY(-2px); box-shadow: 0 8px 0 var(--ink); }
  .kiss:active { transform: translateY(5px); box-shadow: 0 1px 0 var(--ink); }
  .kiss:focus-visible, .wall button:focus-visible {
    outline: 3px solid var(--ink);
    outline-offset: 3px;
  }

  .wall {
    list-style: none;
    padding: 0;
    margin: 3rem auto 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: .6rem;
    max-width: 52rem;
  }
  .wall button {
    font: inherit;
    font-weight: 500;
    color: var(--ink);
    background: var(--soft);
    border: 2px solid transparent;
    border-radius: 999px;
    padding: .45rem 1rem;
    cursor: pointer;
    transition: background-color .15s ease, border-color .15s ease;
  }
  .wall button:hover { border-color: var(--ink); }
  .wall button[aria-pressed="true"] { background: var(--ink); color: var(--bg); }

  footer {
    padding: 1.5rem;
    text-align: center;
    font-size: .95rem;
    opacity: .7;
  }

  .heart {
    position: fixed;
    bottom: -2rem;
    pointer-events: none;
    font-size: 1.6rem;
    animation: float var(--t, 3s) ease-in forwards;
    z-index: 10;
  }
  @keyframes float {
    to { transform: translate(var(--dx, 0), -110vh) rotate(var(--r, 0deg)); opacity: 0; }
  }

  @media (prefers-reduced-motion: reduce) {
    body { transition: none; }
    .greet.swap span, .heart { animation: none; }
    .heart { display: none; }
  }
</style>
</head>
<body>

<header>Bienvenue</header>

<main>
  <div class="hero">
    <p class="lead">Coucou les jolies nanas du monde entier,</p>
    <h1 class="greet" id="greet" aria-live="polite"><span>Bonjour</span></h1>
    <p class="lang" id="lang">français</p>

    <p class="message">
      Où que vous soyez, quelle que soit la langue dans laquelle vous le dites,
      cette page est là pour vous envoyer un grand sourire.
    </p>

    <button class="kiss" id="kiss" type="button">Envoyer des bisous</button>

    <ul class="wall" id="wall" aria-label="Choisir une langue"></ul>
  </div>
</main>

<footer>Fait avec amour, pour vous toutes.</footer>

<script>
  const greetings = [
    { w: "Bonjour",   l: "français",   c: "#ffd3e2" },
    { w: "Hello",     l: "anglais",    c: "#ffe28a" },
    { w: "Hola",      l: "espagnol",   c: "#ffb59e" },
    { w: "Ciao",      l: "italien",    c: "#c9f0d3" },
    { w: "Olá",       l: "portugais",  c: "#bfe6ff" },
    { w: "Hallo",     l: "allemand",   c: "#e3d4ff" },
    { w: "こんにちは", l: "japonais",   c: "#ffd3e2" },
    { w: "안녕",       l: "coréen",     c: "#ffe28a" },
    { w: "你好",       l: "mandarin",   c: "#ffb59e" },
    { w: "مرحبا",     l: "arabe",      c: "#c9f0d3" },
    { w: "नमस्ते",     l: "hindi",      c: "#bfe6ff" },
    { w: "Привет",    l: "russe",      c: "#e3d4ff" },
    { w: "Merhaba",   l: "turc",       c: "#ffd3e2" },
    { w: "Γεια σου",  l: "grec",       c: "#ffe28a" },
    { w: "Jambo",     l: "swahili",    c: "#ffb59e" },
    { w: "Sawubona",  l: "zoulou",     c: "#c9f0d3" },
    { w: "Aloha",     l: "hawaïen",    c: "#bfe6ff" },
    { w: "Kia ora",   l: "maori",      c: "#e3d4ff" },
    { w: "Xin chào",  l: "vietnamien", c: "#ffd3e2" },
    { w: "สวัสดี",     l: "thaï",       c: "#ffe28a" },
    { w: "Hej",       l: "suédois",    c: "#ffb59e" }
  ];

  const greetEl = document.getElementById("greet");
  const langEl  = document.getElementById("lang");
  const wallEl  = document.getElementById("wall");
  const reduce  = matchMedia("(prefers-reduced-motion: reduce)").matches;
  let index = 0;
  let timer;

  const buttons = greetings.map((g, i) => {
    const li = document.createElement("li");
    const b = document.createElement("button");
    b.type = "button";
    b.textContent = g.w;
    b.setAttribute("aria-pressed", i === 0 ? "true" : "false");
    b.addEventListener("click", () => { show(i); restart(); });
    li.appendChild(b);
    wallEl.appendChild(li);
    return b;
  });

  function show(i) {
    const g = greetings[i];
    buttons[index].setAttribute("aria-pressed", "false");
    buttons[i].setAttribute("aria-pressed", "true");
    index = i;
    greetEl.classList.remove("swap");
    greetEl.innerHTML = "<span></span>";
    greetEl.firstChild.textContent = g.w;
    void greetEl.offsetWidth;
    greetEl.classList.add("swap");
    langEl.textContent = g.l;
    document.documentElement.style.setProperty("--bg", g.c);
  }

  function restart() {
    clearInterval(timer);
    if (!reduce) timer = setInterval(() => show((index + 1) % greetings.length), 2600);
  }
  restart();

  document.getElementById("kiss").addEventListener("click", () => {
    if (reduce) return;
    const symbols = ["💖", "💗", "💕", "💋", "🌸", "✨"];
    for (let n = 0; n < 24; n++) {
      const h = document.createElement("span");
      h.className = "heart";
      h.textContent = symbols[Math.floor(Math.random() * symbols.length)];
      h.style.left = Math.random() * 100 + "vw";
      h.style.setProperty("--t", 2.5 + Math.random() * 2 + "s");
      h.style.setProperty("--dx", (Math.random() * 120 - 60) + "px");
      h.style.setProperty("--r", (Math.random() * 60 - 30) + "deg");
      document.body.appendChild(h);
      setTimeout(() => h.remove(), 5000);
    }
  });
</script>
</body>
</html>