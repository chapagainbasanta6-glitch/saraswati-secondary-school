<h2>Select Stream & Class</h2>

<form method="POST" action="{{ route('teacher.result.select.post') }}">
    @csrf

    <select name="stream" id="stream" required>
        <option value="">Select Stream</option>
        <option value="technical">Technical</option>
        <option value="general">General</option>
    </select>

    <select name="class" id="class" required>
        <option value="">Select Class</option>
    </select>

    <button type="submit">Next</button>
</form>

<script>
document.getElementById('stream').addEventListener('change', function () {
    let stream = this.value;
    let classSelect = document.getElementById('class');

    classSelect.innerHTML = '';

    let options = [];

    if (stream === 'technical') {
        options = [9,10,11,12];
    } else if (stream === 'general') {
        options = ['Nursery','KG',1,2,3,4,5,6,7,8,9,10,11,12];
    }

    options.forEach(c => {
        let opt = document.createElement('option');
        opt.value = c;
        opt.innerHTML = c;
        classSelect.appendChild(opt);
    });
});
</script>
