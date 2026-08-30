<!-- Chatbot Floating Button -->
<div id="chatbot-button" class="chatbot-button">
	<i class="fas fa-solid fa-comment"></i>
</div>

<!-- Chatbot Window -->
<div id="chatbot-window" class="chatbot-window d-none">
	<!-- Header -->
	<div class="chatbot-header">
		<div class="d-flex align-items-center">
			<div class="chatbot-avatar me-2" style="margin-right:15px">
				<i class="fas fa-user"></i>
			</div>
			<div>
				<div class="fw-semibold">
					Asisten Foreneco
				</div>
				<small class="opacity-75">
					Siap membantu Anda
				</small>
			</div>
		</div>
		<div class="d-flex gap-1">
			<!-- Minimize -->
			<!-- <button type="button" id="chatbot-minimize" class="btn-widget text-white" title="Minimize">
				<i class="fas fa-window-minimize"></i>
			</button> -->
			<!-- Close -->
			<button type="button" id="chatbot-close" class="btn-widget text-white" title="Tutup">
                <i class="fas fa-solid fa-xmark"></i>X
			</button>
		</div>
	</div>

	<!-- Messages -->
	<div id="chatbot-messages" class="chatbot-messages">
		<div class="chatbot-message chatbot-message-bot">
			Halo 👋<br>
			Saya Asisten Foreneco.
			<br><br>
			Silakan tanyakan sesuatu kepada saya.
		</div>
	</div>

	<!-- Input -->
	<div class="chatbot-input-container">
		<form id="chatbot-form">
			<div class="input-group">
				<input type="text" id="chatbot-input" class="form-input-widget" placeholder="Ketik pertanyaan..."
					autocomplete="off" maxlength="500">
				<button type="submit" class="btn-widget btn-primary" id="chatbot-send">
					<!-- <i class="bi bi-send-fill"></i> -->
                    <i class="fas fa-solid fa-paper-plane"></i>
				</button>
			</div>
		</form>
	</div>
</div>

<style>
    .btn-widget{
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        background: none;
    }

    .form-input-widget{
        display: block;
        width: 80%;
        height: calc(4.25rem + 2px);
        padding: 1.375rem 0.75rem;
        font-size: 1.3rem;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        border-radius: 2.25rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }

    .chatbot-button {
        position: fixed;
        right: 25px;
        bottom: 85px;

        width: 50px;
        height: 50px;

        border-radius: 50%;

        background: #FF9F67;
        color: #fff;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 25px;

        cursor: pointer;

        box-shadow: 0 4px 15px rgba(0,0,0,.25);

        z-index: 9999;

        transition: all .2s ease;
    }

    .chatbot-button:hover {
        transform: scale(1.08);
    }


    .chatbot-window {
        position: fixed;

        right: 25px;
        bottom: 25px;

        width: 360px;
        height: 520px;

        background: #fff;

        border-radius: 12px;

        box-shadow: 0 5px 30px rgba(0,0,0,.25);

        overflow: hidden;

        z-index: 10000;

        display: flex;
        flex-direction: column;
    }


    .chatbot-header {
        background: #FF9F67;
        color: #fff;

        padding: 12px 15px;

        display: flex;
        align-items: center;
        justify-content: space-between;
    }


    .chatbot-avatar {
        width: 38px;
        height: 38px;

        border-radius: 50%;

        background: rgba(255,255,255,.2);

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 18px;
    }


    .chatbot-messages {
        flex: 1;

        padding: 15px;

        overflow-y: auto;

        background: #f5f6f8;
    }


    .chatbot-message {
        max-width: 85%;

        padding: 10px 13px;

        border-radius: 12px;

        margin-bottom: 10px;

        font-size: 14px;

        line-height: 1.5;

        word-wrap: break-word;
    }


    .chatbot-message-bot {
        background: #fff;

        border-top-left-radius: 3px;

        box-shadow: 0 1px 3px rgba(0,0,0,.08);
    }


    .chatbot-message-user {
        background: #FF9F67;

        color: #fff;

        margin-left: auto;

        border-top-right-radius: 3px;
    }


    .chatbot-input-container {
        padding: 10px;

        background: #fff;

        border-top: 1px solid #eee;
    }


    .chatbot-typing {
        font-size: 13px;

        color: #777;

        font-style: italic;

        margin-bottom: 10px;
    }


    @media (max-width: 576px) {

        .chatbot-window {
            right: 10px;
            bottom: 10px;

            width: calc(100% - 20px);

            height: 70vh;
        }

        .chatbot-button {
            right: 15px;
            bottom: 15px;
        }

    }

</style>


<script>

$(document).ready(function () {

    const chatbotButton = $('#chatbot-button');
    const chatbotWindow = $('#chatbot-window');
    const chatbotInput = $('#chatbot-input');
    const chatbotMessages = $('#chatbot-messages');
    const chatbotForm = $('#chatbot-form');
    const chatbotSend = $('#chatbot-send');


    /*
     * Open chatbot.
     */
    chatbotButton.on('click', function () {

        chatbotButton.addClass('d-none');
        chatbotWindow.removeClass('d-none');

        chatbotInput.focus();

    });


    /*
     * Minimize chatbot.
     */
    $('#chatbot-minimize').on('click', function () {

        chatbotWindow.addClass('d-none');
        chatbotButton.removeClass('d-none');

    });


    /*
     * Close chatbot.
     */
    $('#chatbot-close').on('click', function () {

        chatbotWindow.addClass('d-none');
        chatbotButton.removeClass('d-none');

    });


    /*
     * Submit question.
     */
    chatbotForm.on('submit', function (e) {

        e.preventDefault();

        const question = chatbotInput.val().trim();

        if (!question) {
            return;
        }

        /*
         * Show user message.
         */
        appendMessage(question, 'user');

        chatbotInput.val('');

        /*
         * Disable input while processing.
         */
        setLoading(true);

        /*
         * Show typing indicator.
         */
        const typing = appendTyping();


        $.ajax({
            url: "<?= site_url('chatbot/ask'); ?>",
            type: 'POST',

            dataType: 'json',

            data: {
                question: question
            },

            success: function (response) {

                typing.remove();

                if (!response.success) {

                    appendMessage(
                        response.message || 'Terjadi kesalahan.',
                        'bot'
                    );

                    return;
                }


                if (response.found && response.data) {

                    appendMessage(
                        response.data.answer,
                        'bot'
                    );

                } else {

                    appendMessage(
                        response.message,
                        'bot'
                    );

                }

            },

            error: function (xhr) {

                typing.remove();

                let message =
                    'Maaf, terjadi kesalahan ketika memproses pertanyaan Anda.';

                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {
                    message = xhr.responseJSON.message;
                }

                appendMessage(message, 'bot');

            },

            complete: function () {

                setLoading(false);

                chatbotInput.focus();

            }

        });

    });


    /*
     * Append chat message.
     */
    function appendMessage(message, type) {

        const messageClass =
            type === 'user'
                ? 'chatbot-message-user'
                : 'chatbot-message-bot';


        /*
         * Escape HTML untuk mencegah XSS.
         */
        const safeMessage = escapeHtml(message)
            .replace(/\n/g, '<br>');


        const element = $('<div>')
            .addClass('chatbot-message')
            .addClass(messageClass)
            .html(safeMessage);


        chatbotMessages.append(element);

        scrollToBottom();

    }


    /*
     * Typing indicator.
     */
    function appendTyping() {

        const element = $('<div>')
            .addClass('chatbot-message chatbot-message-bot chatbot-typing')
            .text('Sedang mencari jawaban...');

        chatbotMessages.append(element);

        scrollToBottom();

        return element;

    }


    /*
     * Loading state.
     */
    function setLoading(loading) {

        chatbotInput.prop('disabled', loading);
        chatbotSend.prop('disabled', loading);

    }


    /*
     * Scroll chat to bottom.
     */
    function scrollToBottom() {

        chatbotMessages.scrollTop(
            chatbotMessages[0].scrollHeight
        );

    }


    /*
     * Escape HTML.
     */
    function escapeHtml(text) {

        return $('<div>')
            .text(text)
            .html();

    }

});

</script>