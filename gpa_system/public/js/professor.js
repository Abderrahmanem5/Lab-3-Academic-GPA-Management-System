// public/js/professor.js

$(document).ready(function () {

    // Step 1: semester selected → load courses
    $('#semesterSelect').change(function () {
        var semId = $(this).val();
        if (!semId) {
            $('#courseSelect').prop('disabled', true).html('<option value="">-- اختر المقياس --</option>');
            $('#gradeTableWrapper').hide();
            $('#saveBtn').prop('disabled', true);
            return;
        }
        $.get('api/grades.php', { action: 'courses', semester_id: semId }, function (data) {
            var opts = '<option value="">-- اختر المقياس --</option>';
            $.each(data, function (i, c) {
                opts += '<option value="' + c.id + '">' + c.name + ' (' + c.credits + ' رصيد)</option>';
            });
            $('#courseSelect').html(opts).prop('disabled', false);
            $('#gradeTableWrapper').hide();
            $('#saveBtn').prop('disabled', true);
        }, 'json');
    });

    // Step 2: course selected → load students
    $('#courseSelect').change(function () {
        var semId    = $('#semesterSelect').val();
        var courseId = $(this).val();
        if (!courseId) { $('#gradeTableWrapper').hide(); $('#saveBtn').prop('disabled', true); return; }

        $.get('api/grades.php',
            { action: 'students', semester_id: semId, course_id: courseId },
            function (students) {
                if (!students || students.error) {
                    $('#feedback').html('<div class="alert alert-danger">خطأ: ' + (students.error || 'غير مصرح') + '</div>');
                    return;
                }
                var html = '';
                $.each(students, function (i, s) {
                    html += '<tr>' +
                        '<td>' + (i + 1) + '</td>' +
                        '<td class="fw-medium">' + s.name + '</td>' +
                        '<td class="text-muted">' + s.id + '</td>' +
                        '<td><select name="grade_' + s.id + '" ' +
                        'data-student="' + s.id + '" ' +
                        'class="form-select form-dark form-select-sm grade-input">' +
                        buildOptions(s.grade) +
                        '</select></td></tr>';
                });
                $('#gradeTable tbody').html(html);
                $('#studentCount').text(students.length + ' طالب');
                $('#gradeTableWrapper').show();
                $('#saveBtn').prop('disabled', false);
            }, 'json'
        );
    });

    // Step 3: save grades
    $('#saveBtn').click(function () {
        var semId    = $('#semesterSelect').val();
        var courseId = $('#courseSelect').val();
        var grades   = [];
        $('.grade-input').each(function () {
            if ($(this).val()) {
                grades.push({ student_id: $(this).data('student'), grade: $(this).val() });
            }
        });
        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>جاري الحفظ...');
        var btn = $(this);
        $.post('api/grades.php',
            { action: 'save', semester_id: semId, course_id: courseId, grades: grades },
            function (res) {
                var cls = res.success ? 'alert-success' : 'alert-danger';
                var msg = res.success
                    ? '<i class="bi bi-check-circle me-2"></i>تم حفظ ' + res.saved + ' درجة بنجاح.'
                    : '<i class="bi bi-exclamation-triangle me-2"></i>' + res.error;
                $('#feedback').html('<div class="alert ' + cls + ' alert-dismissible">' + msg +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>حفظ');
            }, 'json'
        ).fail(function () {
            $('#feedback').html('<div class="alert alert-danger">حدث خطأ في الاتصال بالخادم.</div>');
            btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>حفظ');
        });
    });

    function buildOptions(selected) {
        var opts = [['', '-- الدرجة --'], ['4.0', 'A — 4.0'], ['3.0', 'B — 3.0'],
                    ['2.0', 'C — 2.0'], ['1.0', 'D — 1.0'], ['0.0', 'F — 0.0']];
        return opts.map(function (o) {
            var sel = (String(parseFloat(o[0]) || '') === String(parseFloat(selected) || '') && o[0] !== '') ? ' selected' : '';
            if (o[0] === '' && (selected === null || selected === undefined || selected === '')) sel = ' selected';
            return '<option value="' + o[0] + '"' + sel + '>' + o[1] + '</option>';
        }).join('');
    }
});
