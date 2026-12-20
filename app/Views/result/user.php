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
                                        <?php $total_crs = 0 ?>
                                        <?php $total_fnl = 0 ?>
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
                                                    <?php if ($mark['course_status'] == 'edit') : ?>
                                                        <td style="width: 1%;"><a href="<?= base_url('result/final/edit/' . $mark['id']) ?>" class="btn btn-secondary btn-sm round"><?= $mark['course'] ?></a></td>
                                                    <?php else : ?>
                                                        <td style="width: 1%;"><?= $mark['course'] ?></td>
                                                    <?php endif ?>
                                                    <?php if ($mark['final_status'] == 'edit') : ?>
                                                        <td style="width: 1%;"><a href="<?= base_url('result/final/edit/' . $mark['id']) ?>" class="btn btn-secondary btn-sm round"><?= $mark['final'] ?></a></td>
                                                    <?php else : ?>
                                                        <td style="width: 1%;"><?= $mark['final'] ?></td>
                                                    <?php endif ?>
                                                    <td style="width: 1%;"><?= $sum ?></td>
                                                    <?php if (session('lang') != 'ar') : ?>
                                                        <td style="width: 1%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['ramz'] ?></span></td>
                                                        <td style="width: 15%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['name'] ?></span></td>
                                                    <?php else : ?>
                                                        <td style="width: 1%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['ramz_ar'] ?></span></td>
                                                        <td style="width: 15%;"><span class="<?= ($sum < 60 ? 'danger' : '') ?>"><?= $r->grade($sum)['name_ar'] ?></span></td>
                                                    <?php endif ?>
                                                <?php endif ?>
                                            </tr>
                                            <?php $total_crs += $mark['course'] ?>
                                            <?php $total_fnl += $mark['final'] ?>
                                            <?php $total += $sum ?>
                                        <?php endforeach ?>
                                    </tbody>
                                </table><br>
                                <table class="table table-striped table-bordered" style="text-align: center;">
                                    <thead>
                                        <th><?= lang('app.position') ?></th>
                                        <th><?= lang('app.subjects') ?></th>
                                        <th><?= lang('app.total') ?></th>
                                        <th><?= lang('app.muadalaHuu') ?></th>
                                        <th><?= lang('app.masarMuadala') ?></th>
                                    </thead>
                                    <thead>
                                        <th><?= lang('app.fasliy') ?></th>
                                        <td><?= $gpa['subjects'] ?></td>
                                        <td><?= intval($gpa['marks']) ?></td>
                                        <td><?= $gpa['gpa'] ?></td>
                                        <?php if (session('lang') != 'ar') : ?>
                                            <td><span style="color:<?= $r->masar(intval($gpa['gpa']))['colour'] ?>"><b><?= $r->masar(intval($gpa['gpa']))['name'] ?></b></span></td>
                                        <?php else : ?>
                                            <td><span style="color:<?= $r->masar(intval($gpa['gpa']))['colour'] ?>"><b><?= $r->masar(intval($gpa['gpa']))['name_ar'] ?></b></span></td>
                                        <?php endif ?>
                                    </thead>
                                    <thead>
                                        <th><?= lang('app.tarakum') ?></th>
                                        <?php if ($gpa['gpa'] != null) : ?>
                                            <td><b><?= $gpa['subjects'] ?></b></td>
                                            <td><b><?= intval($gpa['marks']) ?></b></td>
                                            <td><b><?= $gpa['gpa'] ?></b></td>
                                            <td>
                                                <span style="color:<?= $r->masar(intval($gpa['gpa']))['colour'] ?>">
                                                    <?php if (session('lang') != 'ar') : ?>
                                                        <b><?= $r->masar(intval($gpa['gpa']))['name'] ?></b>
                                                    <?php else : ?>
                                                        <b><?= $r->masar(intval($gpa['gpa']))['name_ar'] ?></b>
                                                    <?php endif ?>
                                                </span>
                                            </td>
                                        <?php else : ?>
                                            <td><b><?= lang('app.soon') ?></b></td>
                                            <td><b><?= lang('app.soon') ?></b></td>
                                            <td><b><?= lang('app.soon') ?></b></td>
                                            <td><b><?= lang('app.soon') ?></b></td>
                                            <td><b><?= lang('app.soon') ?></b></td>
                                        <?php endif ?>
                                    </thead>
                                </table>
                                <!-- STUDENT POSITION -->
                                <table class="table table-striped table-bordered" style="text-align: center;">
                                    <thead>
                                        <th colspan="3"><?= lang('app.hisposition') ?></th>
                                        <th colspan="3"><?= lang('app.studentCount') ?></th>
                                    </thead>
                                    <thead>
                                        <?php if ($mark['final_status'] != 'gpa') : ?>
                                            <td colspan="3"><b><?= lang('app.soon') ?></b></td>
                                        <?php else : ?>
                                            <td colspan="3"><b><?= $gpa['position'] ?></b></td>
                                        <?php endif ?>
                                        <td colspan="3"><b><?= $gpa['number_of_students'] ?? $c->stuCount($class['id']) ?></b></td>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php if (session('role') == 'admin' && $gpa != null) : ?>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-1">
                                <div class="card-footer border-top-blue-grey border-top-lighten-5">
                                    <?php if ($gpa['course_gpa'] != null) : ?>
                                        <?php if ($results[0]['course_status'] == 'gpa' && $results[0]['course_status'] != 'marked' && $results[0]['course_status'] != null && $results[0]['course_status'] != 'edit') : ?>
                                            <?= form_open('gpa/edit', ['id' => 'change_course']) ?>
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <input type="hidden" name="exam" value="course">
                                            <input type="hidden" name="course_id" value="<?= $gpa['course_id'] ?>">
                                            <input type="hidden" name="year_id" value="<?= $gpa['year_id'] ?>">
                                            <button type="submit" class="btn btn-block btn-lg btn-danger" id="changeCourse"><?= lang('app.edit') ?> - <?= lang('app.fasli1') ?></button>
                                            </form>
                                        <?php else : ?>
                                            <?= form_open('gpa/gpa', ['id' => 'gpa_form_course']) ?>
                                            <input type="hidden" name="gpa_id" value="<?= $gpa['id'] ?>">
                                            <input type="hidden" name="exam" value="course">
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <input type="hidden" name="year_id" value="<?= $gpa['year_id'] ?>">
                                            <input type="hidden" name="course_id" value="<?= $gpa['course_id'] ?>">
                                            <button type="submit" class="btn btn-block btn-lg btn-purple" id="gpaCourse"><?= lang('app.muadalaHuu') ?> - <?= lang('app.fasli1') ?></button>
                                            </form>
                                        <?php endif ?>
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-md-6 mb-1">
                                <div class="card-footer border-top-blue-grey border-top-lighten-5">
                                    <?php if ($gpa['final_gpa'] != null) : ?>
                                        <?php if ($results[0]['final_status'] == 'gpa' && $results[0]['final_status'] != 'marked' && $results[0]['final_status'] != null && $results[0]['final_status'] != 'edit') : ?>
                                            <?= form_open('gpa/edit', ['id' => 'change_final']) ?>
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <input type="hidden" name="exam" value="final">
                                            <input type="hidden" name="course_id" value="<?= $gpa['course_id'] ?>">
                                            <input type="hidden" name="year_id" value="<?= $gpa['year_id'] ?>">
                                            <button type="submit" class="btn btn-block btn-lg btn-danger" id="changeFinal"><?= lang('app.edit') ?> - <?= lang('app.fasli2') ?></button>
                                            </form>
                                        <?php else : ?>
                                            <?= form_open('gpa/gpa', ['id' => 'gpa_form_final']) ?>
                                            <input type="hidden" name="gpa_id" value="<?= $gpa['id'] ?>">
                                            <input type="hidden" name="exam" value="course">
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <input type="hidden" name="year_id" value="<?= $gpa['year_id'] ?>">
                                            <input type="hidden" name="course_id" value="<?= $gpa['course_id'] ?>">
                                            <button type="submit" class="btn btn-block btn-lg btn-purple" id="gpaFinal"><?= lang('app.muadalaHuu') ?> - <?= lang('app.fasli2') ?></button>
                                            </form>
                                        <?php endif ?>
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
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
        all = '<?= base_url('gpa/kashf/' . $user['id'] . '/' . $class['id']) ?>';
        Swal.fire({
            title: "<?= lang('app.print') ?> - <?= lang('app.kashfuDarajat') ?>",
            text: "",
            icon: 'question',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: "<?= lang('app.fasli1') ?>",
            denyButtonText: "<?= lang('app.fasli2') ?>",
            cancelButtonText: "<?= lang('app.total') ?>"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = fasl;
            } else if (result.isDenied) {
                window.location.href = nihai;
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                window.location.href = all;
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
<script>
    $('#changeFinal').on('click', function(e) {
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
                document.getElementById("change_final").submit()
            }
        })
    });
</script>
<script>
    $('#gpaFinal').on('click', function(e) {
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
                document.getElementById("gpa_form_final").submit()
            }
        })
    });
</script>
<?= $this->endSection() ?>
<?= $this->include('layouts/table') ?>