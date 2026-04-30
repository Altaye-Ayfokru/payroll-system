<div class="page-header">
  <div>
    <div class="page-header-title">Leave Management</div>
    <div class="page-header-sub">Track and manage employee leaves</div>
  </div>
  <div class="page-header-actions">
    <?php if ($_SESSION['user_role'] === 'employee'): ?>
    <a href="<?= url('leaves/request') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Apply Leave</a>
    <?php else: ?>
    <a href="<?= url('leaves/approvals') ?>" class="btn btn-warning"><i class="fas fa-clock"></i> Pending Approvals</a>
    <?php endif; ?>
  </div>
</div>

<!-- Leave Balance (for employees) -->
<?php if (!empty($balance)): ?>
<div class="card" style="margin-bottom:20px">
  <div class="card-header"><span class="card-title"><i class="fas fa-balance-scale" style="color:#6366f1;margin-right:8px"></i>Leave Balance <?= date('Y') ?></span></div>
  <div class="card-body">
    <div class="leave-balance-grid">
      <?php
      $leaveTypes = ['annual' => 20, 'sick' => 10, 'casual' => 7, 'maternity' => 90, 'paternity' => 14];
      $taken = [];
      foreach ($balance as $b) $taken[$b['leave_type']] = (int)$b['days_taken'];
      foreach ($leaveTypes as $type => $allowed):
        $used = $taken[$type] ?? 0;
        $remaining = max(0, $allowed - $used);
      ?>
      <div class="leave-balance-card">
        <div class="leave-balance-type"><?= ucfirst($type) ?></div>
        <div class="leave-balance-days"><?= $remaining ?></div>
        <div class="leave-balance-label"><?= $used ?>/<?= $allowed ?> used</div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Leave Table -->
<div class="card">
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <?php if ($_SESSION['user_role'] !== 'employee'): ?><th>Employee</th><?php endif; ?>
          <th>Type</th>
          <th>From</th>
          <th>To</th>
          <th>Days</th>
          <th>Reason</th>
          <th>Status</th>
          <th>Applied</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($leaves)): ?>
        <tr><td colspan="8">
          <div class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
            <div class="empty-state-title">No leave records found</div>
            <?php if ($_SESSION['user_role'] === 'employee'): ?>
            <div class="empty-state-text"><a href="<?= url('leaves/request') ?>" class="btn btn-primary btn-sm" style="margin-top:10px">Apply for Leave</a></div>
            <?php endif; ?>
          </div>
        </td></tr>
        <?php else: ?>
        <?php foreach ($leaves as $l): ?>
        <tr>
          <?php if ($_SESSION['user_role'] !== 'employee'): ?>
          <td>
            <div class="emp-info-name"><?= e($l['employee_name']) ?></div>
            <div class="emp-info-code"><?= e($l['department']) ?></div>
          </td>
          <?php endif; ?>
          <td>
            <span class="badge badge-primary"><?= ucfirst($l['leave_type']) ?></span>
          </td>
          <td><?= formatDate($l['start_date']) ?></td>
          <td><?= formatDate($l['end_date']) ?></td>
          <td><strong><?= (new DateTime($l['start_date']))->diff(new DateTime($l['end_date']))->days + 1 ?></strong></td>
          <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            <?= e($l['reason'] ?: '—') ?>
          </td>
          <td><?= statusBadge($l['status']) ?></td>
          <td><?= timeAgo($l['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
