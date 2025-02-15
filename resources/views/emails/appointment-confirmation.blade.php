<div>
    <h2>Appointment Confirmation</h2>
    <p>Dear {{ $appointment->patient_name }},</p>
    <p>Your appointment with Dr. {{ $appointment->doctor->doctor_id ?? 'N/A' }} is confirmed.</p>
    <ul>
        <li><strong>Dr Name:</strong> Dr. {{ $appointment->doctor->doctor_id }}</li>
        <li><strong>Speciale:</strong> {{ $appointment->specialization }}</li>
        <li><strong>Date:</strong> {{ $appointment->appointment_date }}</li>
        <li><strong>Time Slot:</strong> {{ $appointment->slot }}</li>
        <li><strong>Room:</strong> {{ $appointment->room }}</li>
        <li><strong>Amount:</strong>  ${{ $appointment->amount }}</li>
    </ul>
    <p>Thank you for choosing our hospital!</p>
</div>