<script>
    (function () {
        const copyBtn = document.getElementById('copyFormDataBtn');
        const copySource = document.getElementById('copyFormDataText');
        if (!copyBtn || !copySource) {
            return;
        }

        const originalHtml = copyBtn.innerHTML;
        let resetTimer = null;

        function showCopiedFeedback() {
            copyBtn.innerHTML = '<i class="fa fa-check mr-1"></i> Copied!';
            copyBtn.classList.remove('btn-outline-primary');
            copyBtn.classList.add('btn-success');
            if (resetTimer) clearTimeout(resetTimer);
            resetTimer = setTimeout(function () {
                copyBtn.innerHTML = originalHtml;
                copyBtn.classList.remove('btn-success');
                copyBtn.classList.add('btn-outline-primary');
            }, 2000);
        }

        function fallbackCopy(text) {
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.setAttribute('readonly', '');
            temp.style.position = 'fixed';
            temp.style.left = '-9999px';
            document.body.appendChild(temp);
            temp.select();
            try {
                document.execCommand('copy');
                showCopiedFeedback();
            } finally {
                document.body.removeChild(temp);
            }
        }

        copyBtn.addEventListener('click', function () {
            const text = copySource.value;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(showCopiedFeedback).catch(function () {
                    fallbackCopy(text);
                });
            } else {
                fallbackCopy(text);
            }
        });
    })();
</script>
