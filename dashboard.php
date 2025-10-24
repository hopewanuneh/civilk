<?php require_once "includes/header.php"; ?>
    <main>
        <div class="welcome-section">
            <h1>Welcome to the civil status registraton System</h1> 
            <?php echo ErrorMessage(); echo SuccessMessage(); ?>
            <p>Efficiently fill records with ease.</p>
            <a href="registerbirth.php" class="reg-button">Birth certificate form</a><br>
            <a href="registermarriage.php" class="reg-button">marriage certificate form</a> 
            <?php  ?>
            
            <?php if(isset($_SESSION['adminid'])) ?>
           
        </div>

    </main>

  <?php require_once "includes/footer.php"; ?>