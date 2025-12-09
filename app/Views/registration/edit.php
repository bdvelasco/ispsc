<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
</head>
<body>
    <h1>Editing Registered User</h1>
    <?php if (session()->getFlashdata("error")): ?>
        <p style="color:red">
            <?= session()->getFlashdata('error'); ?>
        </p>
    <?php endif; ?>

    <?php if (session()->getFlashdata("success")): ?>
        <p style="color:green">
            <?= session()->getFlashdata('success'); ?>
        </p>
    <?php endif; ?>

    <form action="<?php echo base_url('saveEdit') ?>" method="post">
        <input type="hidden" name="no" value="<?= $user->reg_no ?>">
        
        <label for="email">Email</label>
        <input id="email" type="text" name="email" value="<?= $user->reg_email ?>">

        <br>
        
        <label for="fname">First Name</label>
        <input id="fname" name="fname" type="text" value="<?= $user->reg_firstname ?>">

        <br>

        <label for="mname">Middle Name</label>
        <input id="mname" name="mname" type="text" value="<?= $user->reg_middlename ?>">

        <br>

        <label for="lname">Last Name</label>
        <input id="lname" name="lname" type="text" value="<?= $user->reg_lastname ?>">

        <br>

        <label for="contact-no">Contact No.</label>
        <input id="contact-no" name="contact-no" type="text" value="<?= $user->reg_contactnumber ?>">

        <button id="action" type="submit">Register</button>
    </form>

    <br>

    <table>
        <thead>
            <th>Email</th>
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Last Name</th>
            <th>Contact Number</th>
            <th>Action</th>
        </thead>
        <tbody>
            <?php foreach($register as $row): ?>
                <tr>
                    <td><?= $row->reg_email ?></td>
                    <td><?= $row->reg_firstname ?></td>
                    <td><?= $row->reg_middlename ?></td>
                    <td><?= $row->reg_lastname ?></td>
                    <td><?= $row->reg_contactnumber ?></td>
                    <td>
                        <a href="<?= base_url("edit?no={$row->reg_no}") ?>">edit</a> |
                        <a href="<?= base_url("delete?no={$row->reg_no}") ?>">delete</a>
                    </td>
                </tr>
            <?php endforeach;?>
        </tbody>
    </table>
</body>
</html>