<form method="POST" action="https://pay.mpaisa.vodafone.com.fj/live/" id="mpaisaForm">
    <input type="hidden" name="requestID" value="{{ $requestId }}">
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="tokenv2" value="{{ $tokenv2 }}">
    
    <button type="submit" class="btn btn-success">Proceed to Pay with M-Paisa</button>
</form>

