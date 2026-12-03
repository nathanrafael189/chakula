<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fbf8f2">
    <meta name="description" content="Fresh, feel-good food made with love. Find your new favorite meal at Chakula.">
    <title>Chakula — good food, good mood</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/static/style.css">
    <script src="/static/app.js" defer></script>
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="/" aria-label="Chakula home"><span class="brand-mark">c</span> chakula<span class="brand-dot">.</span></a>
      <nav class="main-nav" aria-label="Main navigation">
        <a href="#menu">Our menu</a>
        <a href="#story">Our story</a>
      </nav>
      <div class="header-actions">
        <button class="text-button" id="login-button" type="button">Log in</button>
        <button class="button button-dark button-small" id="signup-button" type="button">Join us <span aria-hidden="true">↗</span></button>
        <div class="account-menu" id="account-menu" hidden>
          <span id="account-name"></span>
          <button class="text-button" id="logout-button" type="button">Log out</button>
        </div>
      </div>
    </header>

    <main>
      <section class="hero">
        <div class="hero-copy">
          <p class="eyebrow"><span class="eyebrow-dot"></span> MADE FRESH, EVERY DAY</p>
          <h1>A little joy<br>on <span>every plate.</span></h1>
          <p class="hero-description">Good food brings us together. Find your new favorite, made fresh with love and a little bit of magic.</p>
          <div class="hero-actions">
            <a class="button button-dark" href="#menu">Explore the menu <span aria-hidden="true">↗</span></a>
            <div class="rating"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><span>Made with love, always</span></div>
          </div>
          <div class="hero-note"><span class="note-icon">✳</span><span>Real ingredients.<br><strong>Really good food.</strong></span></div>
        </div>
        <div class="hero-art" aria-label="A table filled with fresh food">
          <div class="art-sun"></div>
          <div class="art-sticker">FRESH<br><span>&</span> HAPPY</div>
          <div class="art-plate"><span class="art-food">🥗</span></div>
          <div class="art-side side-one">🍋</div>
          <div class="art-side side-two">🥑</div>
          <div class="art-caption"><span>01 / 04</span><span>Fresh from our kitchen</span></div>
        </div>
      </section>

      <section class="promise-row" aria-label="What makes us special">
        <div><span class="promise-icon">✳</span><span>Made fresh daily</span></div>
        <div><span class="promise-icon">♡</span><span>Made with love</span></div>
        <div><span class="promise-icon">♧</span><span>Good, honest ingredients</span></div>
        <div><span class="promise-icon">☼</span><span>A little joy in every bite</span></div>
      </section>

      <section class="menu-section" id="menu">
        <div class="section-heading">
          <div><p class="eyebrow">A FEW CROWD FAVORITES</p><h2>Made for <span>your table.</span></h2></div>
          <p>Fresh picks, happy plates. There’s always something good cooking.</p>
        </div>
        <div class="category-row" role="group" aria-label="Filter menu">
          <button class="category-chip active" type="button" data-category="all">Everything</button>
          <button class="category-chip" type="button" data-category="mains">Mains</button>
          <button class="category-chip" type="button" data-category="bowls">Bowls</button>
          <button class="category-chip" type="button" data-category="sides">Sides & treats</button>
        </div>
        <div class="menu-grid">
          <article class="menu-card" data-category="mains">
            <div class="dish-art dish-tomato"><span>🍝</span><span class="dish-tag">A HOUSE FAVORITE</span><button class="favorite" type="button" aria-label="Save Sunshine pasta">♡</button></div>
            <div class="dish-details"><div><h3>Sunshine pasta</h3><p>Tomato, basil, a little parmesan</p></div><span class="price">$12</span></div>
          </article>
          <article class="menu-card" data-category="bowls">
            <div class="dish-art dish-green"><span>🥑</span><span class="dish-tag">FRESH & FEEL-GOOD</span><button class="favorite" type="button" aria-label="Save Green garden bowl">♡</button></div>
            <div class="dish-details"><div><h3>Green garden bowl</h3><p>Avocado, greens, lemon dressing</p></div><span class="price">$14</span></div>
          </article>
          <article class="menu-card" data-category="mains">
            <div class="dish-art dish-burger"><span>🍔</span><span class="dish-tag">A LITTLE INDULGENCE</span><button class="favorite" type="button" aria-label="Save The happy burger">♡</button></div>
            <div class="dish-details"><div><h3>The happy burger</h3><p>Juicy, cheesy, with crispy fries</p></div><span class="price">$15</span></div>
          </article>
          <article class="menu-card" data-category="sides">
            <div class="dish-art dish-treat"><span>🍰</span><span class="dish-tag">SAVE ROOM FOR THIS</span><button class="favorite" type="button" aria-label="Save Little cloud cake">♡</button></div>
            <div class="dish-details"><div><h3>Little cloud cake</h3><p>Soft vanilla, berry, lots of love</p></div><span class="price">$8</span></div>
          </article>
        </div>
      </section>

      <section class="story-section" id="story">
        <div class="story-art"><span>🍊</span><span class="story-sparkle">✳</span></div>
        <div class="story-copy"><p class="eyebrow">A TABLE FOR EVERYONE</p><h2>Food tastes better<br>when we <span>share it.</span></h2><p>We believe a good meal can turn an ordinary day into something special. So we cook with fresh ingredients, big-hearted recipes, and a place at the table for everyone.</p><button class="button button-light" id="story-signup" type="button">Come join our table <span aria-hidden="true">↗</span></button></div>
      </section>

      <section class="newsletter">
        <span class="newsletter-spark">✳</span><div><h2>Good things, straight to your inbox.</h2><p>Fresh updates and little treats. No spam, promise.</p></div><button class="button button-dark" id="newsletter-signup" type="button">Count me in <span aria-hidden="true">↗</span></button>
      </section>
    </main>

    <footer class="site-footer"><a class="brand" href="/"><span class="brand-mark">c</span> chakula<span class="brand-dot">.</span></a><p>Good food. Good mood. Always.</p><span>© 2026 Chakula Kitchen</span></footer>

    <div class="modal-backdrop" id="auth-modal" hidden>
      <section class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <button class="modal-close" id="modal-close" type="button" aria-label="Close">×</button>
        <a class="brand modal-brand" href="/"><span class="brand-mark">c</span> chakula<span class="brand-dot">.</span></a>
        <p class="eyebrow" id="modal-eyebrow">GOOD FOOD, GOOD COMPANY</p>
        <h2 id="modal-title">Come join our table.</h2>
        <p class="modal-intro" id="modal-intro">Create an account to save your favorite things.</p>
        <form id="auth-form">
          <label id="name-field">Your name<input name="name" type="text" autocomplete="name" minlength="2" maxlength="60" placeholder="How should we call you?" required></label>
          <label>Email address<input name="email" type="email" autocomplete="email" maxlength="254" placeholder="you@example.com" required></label>
          <label>Password<input name="password" type="password" autocomplete="new-password" minlength="8" maxlength="128" placeholder="At least 8 characters" required></label>
          <p class="form-message" id="form-message" role="status" aria-live="polite"></p>
          <button class="button button-dark submit-button" id="submit-button" type="submit">Create my account <span aria-hidden="true">↗</span></button>
        </form>
        <p class="switch-mode"><span id="switch-copy">Already have an account?</span> <button id="switch-mode" type="button">Log in</button></p>
      </section>
    </div>
    <div class="toast" id="toast" role="status" aria-live="polite"></div>
  </body>
</html>
