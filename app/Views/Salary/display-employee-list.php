<?php if (!empty($employees)): ?>
    <ul>
        <?php foreach ($employees as $rows): ?>
            <?php $cname = $rows['client_name'] ?? '-'; ?>
            <li class="searchli" 
                onclick="showTabdata('<?php echo $rows['emp_id']; ?>', '<?php echo trim($rows['first_name']) . ' ' . trim($rows['middle_name']) . ' ' . trim($rows['last_name']) . ' [' . $rows['emp_id'] . '] (' . $cname . ')'; ?>')">
                <?php echo $rows['first_name'] . ' ' . $rows['middle_name'] . ' ' . $rows['last_name'] . ' [' . $rows['emp_id'] . '] (' . $cname . ')'; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php elseif (isset($error)): ?>
    <span class="spanclass"><?php echo $error; ?></span>
<?php else: ?>
    <span class="spanclass">No employees found.</span>
<?php endif; ?>
