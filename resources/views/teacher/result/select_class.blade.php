<h2>Select Stream & Class</h2>

<form action="{{ route('teacher.result.entry', ['stream' => $stream, 'class' => $class]) }}" method="GET">
    @csrf

    <!-- STREAM -->
    <label>Stream</label>
    <select name="stream" id="stream" required>
        <option value="">Select Stream</option>
        <option value="technical">Technical</option>
        <option value="general">General</option>
    </select>

    <br><br>

    <!-- CLASS -->
    <label>Class</label>
    <select name="class" id="class" required>
        <option value="">Select Class</option>
    </select>

    <br><br>

    <button type="submit">Next</button>
</form>

<script>
const streamSelect = document.getElementById('stream');
const classSelect = document.getElementById('class');

const classes = {
    technical: ['9', '10', '11', '12'],
    general: ['Nursery', 'KG', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12']
};

streamSelect.addEventListener('change', function () {
    const stream = this.value;

    classSelect.innerHTML = '<option value="">Select Class</option>';

    if (classes[stream]) {
        classes[stream].forEach(cls => {
            const option = document.createElement('option');
            option.value = cls;
            option.textContent = cls;
            classSelect.appendChild(option);
        });
    }
});
</script>
