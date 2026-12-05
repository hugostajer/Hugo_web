<?php
include 'includes/header.php';
?>

<div class="rozlozeni-stranky">

    <div class="hlavni-obsah">
        <section class="clanek">
            <h1>Napiš mi 📬</h1>
            <p>Máš nápad na spolupráci, chceš pokecat nebo se zeptat na něco k IT nebo sportu? Klidně mi napiš!</p>

            <div style="margin: 30px 0; padding: 20px; background: #eef2f6; border-radius: 10px; border-left: 5px solid #007bff;">
                <h3>📧 Rychlý kontakt</h3>
                <p>Nejrychleji mě zastihneš na instagramu, ale i na mailu:</p>
                <a href="mailto:hugostajer@gmail.com" style="font-weight: bold; color: #007bff; font-size: 1.1rem;">hugostajer@gmail.com</a>
            </div>

            <h2>Nebo využij formulář</h2>
            <form action="https://formspree.io/f/maqbkebk" method="POST" class="kontakt-formular">
    
    			<div class="form-group">
        			<label for="jmeno">Tvoje jméno:</label>
        			<input type="text" id="jmeno" name="jmeno" class="form-control" required>
    			</div>

    			<div class="form-group">
        			<label for="email">Tvůj email:</label>
        			<input type="email" id="email" name="email" class="form-control" required>
    			</div>

    			<div class="form-group">
        			<label for="zprava">Zpráva:</label>
        			<textarea id="zprava" name="zprava" class="form-control" required></textarea>
    			</div>

    			<button type="submit" class="btn">Odeslat zprávu</button>
			</form>
           
        </section>
    </div>

    <?php include 'includes/sidebar.php'; ?>

</div>

<?php
include 'includes/footer.php';
?>