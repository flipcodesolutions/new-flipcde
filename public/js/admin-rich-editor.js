(function () {
    function initRichEditors() {
        if (typeof tinymce === "undefined") {
            return;
        }

        const textareas = document.querySelectorAll("textarea.rich-editor:not([data-rich-editor-init])");
        if (!textareas.length) {
            return;
        }

        tinymce.init({
            selector: "textarea.rich-editor:not([data-rich-editor-init])",
            height: 320,
            menubar: false,
            branding: false,
            promotion: false,
            license_key: "gpl",
            plugins: "lists link table code autoresize",
            toolbar:
                "undo redo | blocks | bold italic underline strikethrough | bullist numlist blockquote | link table | removeformat | code",
            block_formats: "Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4",
            content_style: "body { font-family: Helvetica, Arial, sans-serif; font-size: 14px; }",
            setup: function (editor) {
                editor.on("init", function () {
                    if (editor.targetElm) {
                        editor.targetElm.dataset.richEditorInit = "1";
                    }
                });
            },
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initRichEditors);
    } else {
        initRichEditors();
    }
})();
