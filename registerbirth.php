<?php require_once "includes/header.php"; ?>

    <form action="includes/function.php" method="post" class="registerbirth" enctype="multipart/form-data">
    <h2>birth Details</h2>
    <?php echo SuccessMessage(); echo ErrorMessage(); ?>
      <label for="given name">given name</label><br>
      <input type="text" id="given name" name="given_name"><br>
      <label for="surname">surname</label><br>
      <input type="text" id="surname" name="surname"><br>
      <label for="born on">born on</label><br>
      <input type="date" id="born on" name="born_on"><br>
      <label for="born at">born at</label><br>
      <input type="text" id="born at" name="born_at"><br>
      <label for="gender">Gender:</label>
      <input type ="enum" id="gender" name="gender"><br>
      <label for="father name">father name</label><br>
      <input type="text" id="father name" name="father_name"><br>
      <label for="father born at">father born at</label><br>
      <input type="text" id="father born at" name="father_born_at"><br>
      <label for="father born on">father born on</label><br>
      <input type="date" id="father born on" name="father_born_on"><br>
      <label for="father resident at">father resident at</label><br>
      <input type="text" id="father resident at" name="father_resident_at"><br>
      <label for="father occupation">father occupation</label><br>
      <input type="text" id="father occupation" name="father_occupation"><br>
      <label for="father ref doc">father ref doc</label><br>
      <input type="number" id="father ref doc" name="father_ref_doc"><br>
      <label for="mother name">mother name</label><br>
      <input type="text" id="mother name" name="mother_name"><br>
      <label for="mother born at">mother born at</label><br>
      <input type="text" id="mother born at" name="mother_born_at"><br>
      <label for="mother born on">mother born on</label><br>
      <input type="date" id="mother born on" name="mother_born_on"><br>
      <label for="mother resident at">mother resident at</label><br>
      <input type="text" id="mother resident at" name="mother_resident_at"><br>
      <label for="mother occupation">mother occupation</label><br>
      <input type="text" id="mother occupation" name="mother_occupation"><br>
      <label for="mother ref doc">mother ref doc</label><br>
      <input type="number" id="mother ref doc" name="mother_ref_doc"><br>
      <label for="drawn up on">drawn up on</label><br>
      <input type="date" id="drawn up on" name="drawn_up_on"><br>
      <button type="submit" name="registerbirth">Save</button>

    </form>
<?php require_once "includes/footer.php"; ?>