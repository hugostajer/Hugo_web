<?php
include 'includes/header.php';
?>

<div class="rozlozeni-stranky">

    <div class="hlavni-obsah">
        <section class="clanek">
            <h1>Moje projekty 💻</h1>
            <p>Tady je přehled toho, na čem pracuju ve škole nebo ve volném čase.</p>

            <div class="projekty-grid">

                <div class="projekt-karta">
                    <h3>🌍 TravelBlog</h3>
                    <div class="tech-tagy">
                        <span class="tag">PHP</span>
                        <span class="tag">MySQL</span>
                        <span class="tag">CSS</span>
                    </div>
                    <p>Školní projekt cestovatelského blogu na základě lokalit z filmů a seriálů. Uživatelé mohou číst články a prohlížet fotky.</p>
                    <p>Jsme v týmu 4 a já mám na starost php a trochu databáze.</p>
                    <a href="http://travelblog.unas.cz/" class="btn-maly" target="_blank">Zatím ve vývoji</a>
                </div>

                <div class="projekt-karta">
                    <h3>🐧 Linux Server</h3>
                    <div class="tech-tagy">
                        <span class="tag">Ubuntu</span>
                        <span class="tag">Terminál</span>
                    </div>
                    <p>Správa operačních systémů, práce v příkazovém řádku a nastavování serveru.</p>
                    <a href="" class="btn-maly" target="_blank">Nejde přidat odkaz.</a>
                </div>
                
                <div class="projekt-karta">
                    <h3>🚩 Kvíz vlajek</h3>
                    <div class="tech-tagy">
                        <span class="tag">PHP</span>
                        <span class="tag">MYSQL</span>
                        <span class="tag">CSS</span>
                    </div>
                    <p>Kvíz různých mezinárodních vlajek. Stránku mám i nahoře v menu.</p>
                    <a href="./kviz.php" class="btn-maly" target="_blank">Na stránku se dostanete tady</a>
                </div>

                <div class="projekt-karta">
                    <h3>Led cube 4x4x4</h3>
                    <div class="tech-tagy">
                        <span class="tag">Arduino uno</span>
                    </div>
                    <p>Pololetní projekt z předmětu iot, LED kostka 4x4x4 a animace jsou udělané přes Arduino Uno.
                    Hodím vám sem link na video, kde je vidět, jak to funguje.</p>
                    <a href="https://youtu.be/J0-T5qAFy7g?si=mVUvOng9i00WGFtT" class="btn-maly" target="_blank">Tady se můžete podívat na video</a>
                </div>

            </div> 
        </section>
        
        <span style="background-color: #00BFFF">Průběžně budu aktualizovat projekty a stránky.</span>
    </div>

    <?php include 'includes/sidebar.php'; ?>

</div>

<?php
include 'includes/footer.php';
?>