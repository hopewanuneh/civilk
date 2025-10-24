<?php require_once "includes/header.php"; ?>

    <form action="includes/function.php" method="post" class="registermarriage" enctype="multipart/form-data">
    <h2>marriage Details</h2>
    <?php echo SuccessMessage(); echo ErrorMessage(); ?>
      <label for="bride given name">bride given name</label><br>
      <input type="text" id="bride given name" name="bride_given_name"><br>
      <label for="bride surname">bride surname</label><br>
      <input type="text" id="bride surname" name="bride_surname"><br>
      <label for="bride id num">bride id num</label><br>
      <input type="number" id="bride id num" name="bride_id_num"><br>
      <label for="bride place of birth">bride place of birth</label><br>
      <input type="text" id="bride place of birth" name="bride_place_of_birth"><br>
      <label for=" bride born on">bride born on</label><br>
      <input type="date" id="bride born on" name="bride_born_on"><br>
      <label for="bride father name">bride father name</label><br>
      <input type="text" id="bride father name" name="bride_father_name"><br>
      <label for="bride mother name">bride mother name</label><br>
      <input type="text" id="bride mother name" name="bride_mother_name"><br> <label for="bride father name">bride father name</label><br>
      <label for="bride family head">bride family head</label><br>
      <input type="text" id="bride family head" name="bride_family_head"><br>
      <label for="bride witness name">bride witness name</label><br>
      <input type="text" id="bride witness name" name="bride_witness_name"><br>
      <label for="bride profession">bride profession</label><br>
      <input type="text" id="bride profession" name="bride_profession"><br>
      <label for="bride nationality">bride nationality</label><br>
      <input type="text" id="bride nationality" name="bride_nationality"><br>
      <label for="bride resident at">bride resident at</label><br>
      <input type="text" id="bride resident at" name="bride_resident_at"><br>
      <label for="groom given name">groom given name</label><br>
      <input type="text" id="groom given name" name="groom_given_name"><br>
      <label for="groom surname">groom surname</label><br>
      <input type="text" id="groom surname" name="groom_surname"><br>
      <label for="groom id num">groom id num</label><br>
      <input type="number" id="groom id num" name="groom_id_num"><br>
      <label for="groom place of birth">groom place of birth</label><br>
      <input type="text" id="groom place of birth" name="groom_place_of_birth"><br>
      <label for=" groom born on">groom born on</label><br>
      <input type="date" id="groom born on" name="groom_born_on"><br>
      <label for="groom father name">groom father name</label><br>
      <input type="text" id="groom father name" name="groom_father_name"><br>
      <label for="groom mother name">groom mother name</label><br>
      <input type="text" id="groom mother name" name="groom_mother_name"><br> <label for="bride father name">bride father name</label><br>
      <label for="groom family head">groom family head</label><br>
      <input type="text" id="groom family head" name="groom_family_head"><br>
      <label for="groom witness name">groom witness name</label><br>
      <input type="text" id="groom witness name" name="groom_witness_name"><br>
      <label for="groom profession">groom profession</label><br>
      <input type="text" id="groom profession" name="groom_profession"><br>
      <label for="groom nationality">groom nationality</label><br>
      <input type="text" id="groom nationality" name="groom_nationality"><br>
      <label for="groom resident at">groom resident at</label><br>
      <input type="text" id="groom resident at" name="groom_resident_at"><br>
      <label for="marriage type">marriage type:</label>
      <input type ="enum" id="marriage type" name="marriage_type"><br>
      <label for="objections">objections:</label>
      <input type ="enum" id="objections" name="objections"><br>
      <label for="matrimonial regime">matrimonial regime:</label>
      <input type ="enum" id="matrionial regime" name="matrimonial_regime"><br>
      <button type="submit" name="registermarriage">Save</button>

    </form>
<?php require_once "includes/footer.php"; ?>