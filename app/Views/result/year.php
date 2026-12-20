<?php
if (session('lang') != 'ar') {
    $name = $user['name'] . ' ' . $user['mname'] . ' ' . $user['lname'];
} else {
    $name = $user['name_ar'] . ' ' . $user['mname_ar'] . ' ' . $user['lname_ar'];
}
?>
<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="tab-content pt-1 border-grey border-lighten-2 border-0-top">
            <div role="tabpanel" class="tab-pane active" id="fasl1" aria-expanded="true" aria-labelledby="base-fasl1">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h2>
                                <b>
                                    <?php if (session('lang') != 'ar') : ?>
                                        <?= $user['name'] ?> <?= $user['mname'] ?> <?= $user['lname'] ?>
                                    <?php else : ?>
                                        <?= $user['name_ar'] ?> <?= $user['mname_ar'] ?> <?= $user['lname_ar'] ?>
                                    <?php endif ?>
                                </b>
                                <button class="btn btn-warning box-shadow-1 round pull-right" id="kashf"><?= lang('app.kashfuDarajat') ?></button>
                            </h2>
                        </div>
                        <div class="card-content collapse show">
                            <div class="card-body card-dashboard">
                                <table class="table table-striped table-bordered attendance">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th><?= lang('app.subject') ?></th>
                                            <th><?= lang('app.fasli1') ?></th>
                                            <th><?= lang('app.fasli2') ?></th>
                                            <th><?= lang('app.total') ?></th>
                                            <th><?= lang('app.grade') ?></th>
                                            <th><?= lang('app.taqdir') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $total = 0 ?>
                                        <?php foreach ($subjects as $key => $dt) : ?>
                                            <?php $mark = $r->mark($class['id'], $user['id'], $dt['subject_id']) ?>
                                            <?php $subject = $r->subject($dt['subject_id']) ?>
                                            <?php $sum = ($mark['course'] + $mark['final']) ?? 0 ?>
                                            <tr>
                                                <td style="width: 1%;"><?= $key + 1 ?></td>
                                                <td style="width: 15%;">
                                                    <?php if (session('lang') != 'ar') : ?>
                                                        <?= $subject['name'] ?>
                                                    <?php else : ?>
                                                        <?= $subject['name_ar'] ?>
                                                    <?php endif ?>
                                                </td>
                                                <?php if (session('role') == 'student') : ?>
                                                    <td style="width: 1%;"><?= $mark['course'] ?? '*' ?></td>
                                                    <td style="width: 1%;"><?= $mark['final'] ?? '*' ?></td>
                                                    <?php if ($mark['course_status'] == null) : ?>
                                                        <td style="width: 1%;">*</td>
                                                        <td style="width: 1%;">*</td>
                                                        <td style="width: 15%;">*</td>
                                                    <?php elseif ($mark['course_status'] == 'marked' || $mark['course_status'] == 'edit') : ?>
                                                        <td style="width: 1%;">*</td>
                                                        <?php if (session('lang') != 'ar') : ?>
                                                            <td style="width: 1%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['ramz'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['name'] ?></span></td>
                                                        <?php else : ?>
                                                            <td style="width: 1%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['ramz_ar'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['name_ar'] ?></span></td>
                                                        <?php endif ?>
                                                    <?php elseif ($mark['course_status'] == 'gpa' && $mark['final_status'] == null) : ?>
                                                        <td style="width: 1%;">*</td>
                                                        <?php if (session('lang') != 'ar') : ?>
                                                            <td style="width: 1%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['ramz'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['name'] ?></span></td>
                                                        <?php else : ?>
                                                            <td style="width: 1%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['ramz_ar'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['name_ar'] ?></span></td>
                                                        <?php endif ?>
                                                    <?php elseif ($mark['final_status'] == 'marked' && $mark['final_status'] == 'edit') : ?>
                                                        <td style="width: 1%;"><?= $sum ?></td>
                                                        <?php if (session('lang') != 'ar') : ?>
                                                            <td style="width: 1%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['ramz'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['name'] ?></span></td>
                                                        <?php else : ?>
                                                            <td style="width: 1%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['ramz_ar'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['name_ar'] ?></span></td>
                                                        <?php endif ?>
                                                    <?php endif ?>
                                                <?php else : ?>
                                                    <?php if ($mark['course_status'] == null) : ?>
                                                        <td style="width: 1%;">*</td>
                                                        <td style="width: 1%;">*</td>
                                                        <td style="width: 1%;">*</td>
                                                        <td style="width: 1%;">*</td>
                                                        <td style="width: 1%;">*</td>
                                                    <?php elseif ($mark['course_status'] == 'marked' || $mark['course_status'] == 'edit') : ?>
                                                        <td style="width: 1%;"><a href="<?= base_url('result/course/edit/' . $mark['id']) ?>" class="btn btn-secondary btn-sm round"><?= $mark['course'] ?></a></td>
                                                        <td style="width: 1%;">*</td>
                                                        <td style="width: 1%;">*</td>
                                                        <?php if (session('lang') != 'ar') : ?>
                                                            <td style="width: 1%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['ramz'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['name'] ?></span></td>
                                                        <?php else : ?>
                                                            <td style="width: 1%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['ramz_ar'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['name_ar'] ?></span></td>
                                                        <?php endif ?>
                                                    <?php elseif ($mark['course_status'] == 'gpa' && $mark['final_status'] == null) : ?>
                                                        <td style="width: 1%;"><?= $mark['course'] ?></td>
                                                        <td style="width: 1%;">*</td>
                                                        <td style="width: 1%;">*</td>
                                                        <?php if (session('lang') != 'ar') : ?>
                                                            <td style="width: 1%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['ramz'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['name'] ?></span></td>
                                                        <?php else : ?>
                                                            <td style="width: 1%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['ramz_ar'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($mark['course'] * 2 < 60 ? 'danger' : '') ?>"><?= $r->grade($mark['course'] * 2)['name_ar'] ?></span></td>
                                                        <?php endif ?>
                                                    <?php elseif ($mark['final_status'] == 'marked' && $mark['final_status'] == 'edit') : ?>
                                                        <td style="width: 1%;"><?= $mark['course'] ?></td>
                                                        <td style="width: 1%;"><a href="<?= base_url('result/final/edit/' . $mark['id']) ?>" class="btn btn-secondary btn-sm round"><?= $mark['final'] ?></a></td>
                                                        <td style="width: 1%;"><?= $sum ?></td>
                                                        <?php if (session('lang') != 'ar') : ?>
                                                            <td style="width: 1%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['ramz'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['name'] ?></span></td>
                                                        <?php else : ?>
                                                            <td style="width: 1%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['ramz_ar'] ?></span></td>
                                                            <td style="width: 15%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['name_ar'] ?></span></td>
                                                        <?php endif ?>
                                                    <?php endif ?>
                                                <?php endif ?>
                                            </tr>
                                            <?php $total += $mark['course'] ?>
                                        <?php endforeach ?>
                                    </tbody>
                                </table><br>
                                <?php if ($mark['course_status'] != null) : ?>
                                    <table class="table table-striped table-bordered" style="text-align: center;">
                                        <thead>
                                            <th><?= lang('app.subjects') ?></th>
                                            <th><?= lang('app.total') ?></th>
                                        </thead>
                                        <thead>
                                            <td><?= count($subjects) ?></td>
                                            <td><?= $total ?></td>
                                        </thead>
                                    </table>
                                <?php endif ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('#kashf').on('click', function(e) {
        e.preventDefault();
        fasl = '<?= base_url('gpa/report/course/' . $user['id'] . '/' . $class['id']) ?>';
        nihai = '<?= base_url('gpa/report/final/' . $user['id'] . '/' . $class['id']) ?>';
        Swal.fire({
            title: "<?= lang('app.print') ?> - <?= lang('app.kashfuDarajat') ?>",
            text: "",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: "<?= lang('app.fasli1') ?>",
            cancelButtonText: "<?= lang('app.fasli2') ?>"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = fasl;
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                window.location.href = nihai;
            }
        });
    });
</script>
<script>
    $('#changeCourse').on('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '<?= lang('app.edit') ?>',
            text: "<?= lang('app.editResults') ?>: <?= $name ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<?= lang('app.yes') ?>',
            cancelButtonText: '<?= lang('app.no') ?>',
        }).then(function(result) {
            if (result.value) {
                document.getElementById("change_course").submit()
            }
        })
    });
</script>
<script>
    $('#gpaCourse').on('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '<?= lang('app.muadalaHuu') ?>',
            text: "<?= lang('app.assignPositions') ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<?= lang('app.yes') ?>',
            cancelButtonText: '<?= lang('app.no') ?>',
        }).then(function(result) {
            if (result.value) {
                document.getElementById("gpa_form_course").submit()
            }
        })
    });
</script>
<?= $this->endSection() ?>
<?= $this->include('layouts/table') ?>