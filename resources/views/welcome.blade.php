@extends('User.navbar')
@section('user')
<main id="top">

<!-- HERO -->
<section class="hero">
  <div class="hero__meta">
    <span>N°01</span><span>—</span><span>Maison de Beauté</span>
  </div>
  <div class="hero__lines">
    <p class="reveal" data-delay="0">A house of</p>
    <p class="reveal" data-delay="120">quiet ceremony,</p>
    <p class="reveal" data-delay="240">considered touch,</p>
    <p class="reveal" data-delay="360">and luminous skin.</p>
  </div>
  <h1 class="hero__title" aria-label="Charme">
    <span>C</span><span>H</span><span>A</span><span>R</span><span>M</span><span>E</span>
  </h1>
  <div class="hero__foot">
    <p>Paris · Le Marais</p>
  </div>
  <div class="hero__photo" aria-hidden="true"></div>
</section>

<!-- SPACE -->
<section class="space" id="space">
  <p class="eyebrow">— The Space</p>
  <div class="space__grid">
    <div class="space__copy">
      <h2>An atelier built for slowness, light, and the rituals in between.</h2>
      <p>Lime-washed walls, hand-thrown ceramics, and natural linen. Every corner of CHARME is composed to feel less like a salon and more like a private apartment in the 3rd.</p>
    </div>
    <figure class="space__img space__img--a zoom"><div></div></figure>
    <figure class="space__img space__img--b zoom"><div></div></figure>
    <figure class="space__img space__img--c zoom"><div></div></figure>
  </div>

  <div class="metrics">
    <div class="metric"><span class="metric__num" data-count="10400">0</span><span class="metric__suf">+</span><p>Clients welcomed</p></div>
    <div class="metric"><span class="metric__num" data-count="99">0</span><span class="metric__suf">%</span><p>Would return</p></div>
    <div class="metric"><span class="metric__num" data-count="38">0</span><span class="metric__suf"></span><p>Signature rituals</p></div>
    <div class="metric"><span class="metric__num" data-count="7">0</span><span class="metric__suf"></span><p>Years in Le Marais</p></div>
  </div>
</section>

<!-- STORY -->
<section class="story" id="story">
  <figure class="story__portrait"><div></div><figcaption>Léa Marchetti · Founder & Lead Esthéticienne</figcaption></figure>
  <article class="story__copy">
    <p class="eyebrow">— Our Story</p>
    <h2>Beauty, written in lowercase.</h2>
    <p>I opened CHARME after a decade behind chairs that felt more like assembly lines than ateliers. I wanted a room where a facial could feel like a long exhale — where the music was chosen, the tea was warm, and the woman in the chair was the entire point.</p>
    <p>Every protocol here is built around one belief: that real luxury is the absence of rush.</p>
    <p class="sign">— Léa</p>
  </article>
</section>

<!-- CAROUSEL -->
<section class="carousel-wrap">
  <div class="carousel-head">
    <p class="eyebrow">— Saison Été</p>
    <h2>Summer-ready rituals.</h2>
    <div class="carousel-arrows">
      <button data-dir="-1" aria-label="Previous">←</button>
      <button data-dir="1" aria-label="Next">→</button>
    </div>
  </div>
  <div class="carousel" id="carousel">
    <article class="slide"><div class="slide__img s1"></div><h3>Glow Infusion Facial</h3><p>60 min · Vitamin-C lift</p><span>€140</span></article>
    <article class="slide"><div class="slide__img s2"></div><h3>Lash Couture</h3><p>110 min · Hand-mapped set</p><span>€180</span></article>
    <article class="slide"><div class="slide__img s3"></div><h3>Brow Architecture</h3><p>45 min · Sculpt & tint</p><span>€75</span></article>
    <article class="slide"><div class="slide__img s4"></div><h3>Sun-Kissed Body Glaze</h3><p>50 min · Organic tan</p><span>€110</span></article>
    <article class="slide"><div class="slide__img s5"></div><h3>Marble Manicure</h3><p>75 min · Gel & ritual soak</p><span>€65</span></article>
    <article class="slide"><div class="slide__img s6"></div><h3>Scalp Reset</h3><p>40 min · Botanical detox</p><span>€55</span></article>
  </div>
</section>

<!-- WORK / STICKY CARDS -->
<section class="work" id="work">
  <div class="work__intro">
    <p class="eyebrow">— Our Work</p>
    <h2>Four rituals,<br/>quietly transformative.</h2>
    <p>Each card is a protocol — what we see, what we do, and what you leave with.</p>
  </div>

  <div class="stack">
    <article class="stack__card" style="--i:0">
      <div class="stack__num">01</div>
      <div class="stack__body">
        <h3>The Luminère Facial</h3>
        <div class="pair"><h4>Problem</h4><p>Dullness, congestion, and an uneven tone from city air and late nights.</p></div>
        <div class="pair"><h4>Ritual</h4><p>Enzyme polish, lymphatic gua sha, oxygen-infused vitamin C, and a cold-stone finish.</p></div>
        <div class="stack__meta"><span>90 minutes</span><span>€180</span></div>
      </div>
    </article>

    <article class="stack__card" style="--i:1">
      <div class="stack__num">02</div>
      <div class="stack__body">
        <h3>Bespoke Lash Couture</h3>
        <div class="pair"><h4>Problem</h4><p>Sparse, asymmetric lashes — and a fear of looking "done."</p></div>
        <div class="pair"><h4>Ritual</h4><p>Eye-mapping consultation, weightless silk fans, hand-tied to your natural lash line.</p></div>
        <div class="stack__meta"><span>110 minutes</span><span>€220</span></div>
      </div>
    </article>

    <article class="stack__card" style="--i:2">
      <div class="stack__num">03</div>
      <div class="stack__body">
        <h3>Marbre Manucure</h3>
        <div class="pair"><h4>Problem</h4><p>Brittle nails and a manicure that never lasts past day five.</p></div>
        <div class="pair"><h4>Ritual</h4><p>Warm oil soak, Russian dry shaping, BIAB build, and a hand-painted marbled finish.</p></div>
        <div class="stack__meta"><span>75 minutes</span><span>€95</span></div>
      </div>
    </article>

    <article class="stack__card" style="--i:3">
      <div class="stack__num">04</div>
      <div class="stack__body">
        <h3>Hair & Scalp Reset</h3>
        <div class="pair"><h4>Problem</h4><p>Limp roots, build-up, and a scalp that feels tight by midday.</p></div>
        <div class="pair"><h4>Ritual</h4><p>Botanical clay detox, 20-minute pressure-point massage, and a featherlight blow-out.</p></div>
        <div class="stack__meta"><span>60 minutes</span><span>€110</span></div>
      </div>
    </article>
  </div>
</section>

<!-- MARQUEE -->
<section class="trust" id="trust">
  <p class="eyebrow center">— The Maisons We Trust</p>
  <div class="marquee">
    <div class="marquee__track">
      <span>Augustinus Bader</span><span>·</span>
      <span>Tata Harper</span><span>·</span>
      <span>Susanne Kaufmann</span><span>·</span>
      <span>Dr. Barbara Sturm</span><span>·</span>
      <span>Sisley Paris</span><span>·</span>
      <span>Biologique Recherche</span><span>·</span>
      <span>Royal Fern</span><span>·</span>
      <span>Westman Atelier</span><span>·</span>
      <span>Augustinus Bader</span><span>·</span>
      <span>Tata Harper</span><span>·</span>
      <span>Susanne Kaufmann</span><span>·</span>
      <span>Dr. Barbara Sturm</span><span>·</span>
      <span>Sisley Paris</span><span>·</span>
      <span>Biologique Recherche</span><span>·</span>
      <span>Royal Fern</span><span>·</span>
      <span>Westman Atelier</span><span>·</span>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="team" id="team">
  <div class="team__head">
    <p class="eyebrow">— The Atelier</p>
    <h2>Hands you'll remember.</h2>
  </div>
  <div class="team__grid">
    <article class="member fade-up"><div class="member__img m1"></div><h3>Léa Marchetti</h3><p>Founder · Lead Facialist</p><div class="tags"><span>Gua Sha</span><span>Acne</span></div></article>
    <article class="member fade-up"><div class="member__img m2"></div><h3>Inès Okafor</h3><p>Lash Director</p><div class="tags"><span>Mega Volume</span><span>Mapping</span></div></article>
    <article class="member fade-up"><div class="member__img m3"></div><h3>Mira Lindqvist</h3><p>Brow Architect</p><div class="tags"><span>Lamination</span><span>Tint</span></div></article>
    <article class="member fade-up"><div class="member__img m4"></div><h3>Anouk Devereux</h3><p>Nail Artisan</p><div class="tags"><span>BIAB</span><span>Hand-Paint</span></div></article>
  </div>
</section>

<!-- FAQ -->
<section class="faq" id="faq">
  <p class="eyebrow">— Slow Answers</p>
  <h2>Questions, considered.</h2>
  <div class="faq__list">
    <details><summary>How far in advance should I book?<i>+</i></summary><p>Most rituals open three weeks out. Saturday slots tend to be claimed within hours of release — joining our list gives you early access on Sundays at 8pm.</p></details>
    <details><summary>Do you accept walk-ins?<i>+</i></summary><p>The atelier holds only four chairs, so every visit is reserved. We'd rather give one woman our full attention than rush three.</p></details>
    <details><summary>What if I need to reschedule?<i>+</i></summary><p>A gentle 24-hour window, with one complimentary reschedule per quarter. After that we ask for 50% of the ritual fee to protect your artist's time.</p></details>
    <details><summary>Is the studio quiet, or social?<i>+</i></summary><p>Beautifully quiet. We play soft instrumental sets, keep voices low, and never seat strangers side-by-side.</p></details>
    <details><summary>Can I book a private session for two?<i>+</i></summary><p>Yes — the back room transforms into a private duo suite with champagne service. Please request via the notes field below.</p></details>
  </div>
</section>

</section>
@endsection