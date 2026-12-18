<div class="alert alert-danger itanoh-verify-banner" id="verify-reminder" style="display:none;">
    <div class="itanoh-verify-state is-ask" id="verifyAskState">
        Veuillez vérifier votre adresse e-mail pour activer votre compte.
        <a href="javascript:void(0);" onclick="send_verification_link();" class="verfify-button" id="verifySendBtn">Cliquez ici</a>
        <a href="javascript:void(0);" onclick="why_this();" class="verfify-button why" style="color: black;font-size: 12px;">(Pourquoi ça)</a>
    </div>
    <div class="itanoh-verify-state is-wait" id="verifyWaitState" style="display:none;" aria-live="polite">
        <span class="itanoh-verify-spinner" aria-hidden="true"></span>
        Veuillez patienter… envoi de l'e-mail de vérification en cours.
    </div>
    <div class="itanoh-verify-state is-ok" id="verifyOkState" style="display:none;" aria-live="polite">
        Un lien de vérification a été envoyé à votre adresse e-mail. Vérifiez votre boîte de réception (et les spams).
    </div>
    <div class="itanoh-verify-state is-err" id="verifyErrState" style="display:none;" aria-live="polite">
        <span id="verifyErrText">L'envoi de l'e-mail a échoué. Réessayez.</span>
        <a href="javascript:void(0);" onclick="send_verification_link();" class="verfify-button">Réessayer</a>
    </div>
</div>