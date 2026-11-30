<?php
include "../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <title>PHP Form Validation Example</title>
</head>

<body>

    <h1>PHP Form Validation Example</h1>

    <p style="color:red;">* required field</p>

    <form method="post" action="">

        <label for="Name">Name:</label>
        <input type="text" id="Name" name="Name"
            value="<?php echo htmlspecialchars($Name); ?>">

        <span style="color:red;">
            <?php echo $NameError; ?>
        </span>

        <br><br>

        <label for="Email">E-mail:</label>
        <input type="text" id="Email" name="Email"
            value="<?php echo htmlspecialchars($Email); ?>">

        <span style="color:red;">
            <?php echo $EmailError; ?>
        </span>

        <br><br>

        <label for="Website">Website:</label>
        <input type="text" id="Website" name="Website"
            value="<?php echo htmlspecialchars($Website); ?>">

        <span style="color:red;">
            <?php echo $WebsiteError; ?>
        </span>

        <br><br>

        <label for="Comment">Comment:</label>
        <textarea id="Comment" name="Comment"><?php echo htmlspecialchars($Comment); ?></textarea>

        <br><br>

        Gender:

        <input type="checkbox" id="Female" name="Gender[]" value="Female"
            <?php if (in_array("Female", $Gender)) echo "checked"; ?>>
        <label for="Female">Female</label>

        <input type="checkbox" id="Male" name="Gender[]" value="Male"
            <?php if (in_array("Male", $Gender)) echo "checked"; ?>>
        <label for="Male">Male</label>

        <input type="checkbox" id="Other" name="Gender[]" value="Other"
            <?php if (in_array("Other", $Gender)) echo "checked"; ?>>
        <label for="Other">Other</label>

        <span style="color:red;">
            <?php echo $GenderError; ?>
        </span>

        <br><br>

        <input type="submit" id="submit" value="Submit">

    </form>

</body>
</html>