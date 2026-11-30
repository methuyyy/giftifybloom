﻿<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(__('Write Your Card')); ?> — Giftify Bloom</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <style>
        /* Layout grid 2 kolom — KIRI fixed, KANAN sisa */
        .msg-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 3rem;
            align-items: start;
        }
        @media (max-width: 1023px) {
            .msg-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Preview card — ukuran tetap, tidak terpengaruh konten */
        #card-preview {
            width: 320px;
            height: 450px;
            flex-shrink: 0;
            overflow: hidden;
        }
        @media (max-width: 639px) {
            #card-preview {
                width: 280px;
                height: 400px;
            }
        }

        /* Preview message — wrap newline, tidak clip */
        #preview-message {
            white-space: pre-wrap;
            word-break: break-word;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 8;
            -webkit-box-orient: vertical;
        }

        /* ── Toolbar ── */
        .fmt-toolbar {
            display: flex;
            align-items: center;
            gap: 2px;
            padding: 6px 10px;
            background: #fff8f4;
            border: 2px solid #ddd6fe;
            border-bottom: none;
            border-radius: 16px 16px 0 0;
        }
        .fmt-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 14px;
            color: #5b21b6;
            font-family: Georgia, serif;
            transition: background .15s;
        }
        .fmt-btn:hover, .fmt-btn.active { background: #ddd6fe; }
        .fmt-btn .sep { width: 1px; height: 18px; background: #e8c8d8; margin: 0 4px; }
        .fmt-sep { width: 1px; height: 20px; background: #e8c8d8; margin: 0 4px; }

        /* ── Rich editor ── */
        #message-editor {
            min-height: 128px;
            outline: none;
            padding: 14px 20px;
            font-size: 0.875rem;
            line-height: 1.65;
            color: #1e1b4b;
            background: white;
            border: 2px solid #ddd6fe;
            border-top: none;
            border-radius: 0 0 16px 16px;
            word-break: break-word;
            white-space: pre-wrap;
        }
        #message-editor:focus { border-color: #8b5cf6; outline: none; }
        #message-editor:empty:before {
            content: attr(data-placeholder);
            color: #d1d5db;
            pointer-events: none;
        }
        #message-editor b, #message-editor strong { font-weight: 700; }
        #message-editor i, #message-editor em     { font-style: italic; }
        #message-editor s, #message-editor strike { text-decoration: line-through; }
        #message-editor u                          { text-decoration: underline; }
    </style>
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

    <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
    <div class="mt-[74px]"></div>

    <?php if (isset($component)) { $__componentOriginal0ad9e9fabd478bb72d410d6a9b21b8bd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0ad9e9fabd478bb72d410d6a9b21b8bd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.step-indicator','data' => ['current' => 4]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('step-indicator'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['current' => 4]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0ad9e9fabd478bb72d410d6a9b21b8bd)): ?>
<?php $attributes = $__attributesOriginal0ad9e9fabd478bb72d410d6a9b21b8bd; ?>
<?php unset($__attributesOriginal0ad9e9fabd478bb72d410d6a9b21b8bd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0ad9e9fabd478bb72d410d6a9b21b8bd)): ?>
<?php $component = $__componentOriginal0ad9e9fabd478bb72d410d6a9b21b8bd; ?>
<?php unset($__componentOriginal0ad9e9fabd478bb72d410d6a9b21b8bd); ?>
<?php endif; ?>

    <section class="relative w-full py-6 sm:py-8 lg:py-10">
        <!-- Diubah dari max-w-5xl ke max-w-7xl agar sejajar lurus dengan container navbar -->
        <div class="w-full max-w-7xl mx-auto px-6 sm:px-10 lg:px-16">

            
            <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-12">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#6d2857] mb-3"
                    style="font-family:'Brush Script MT','Segoe Script',cursive; font-style:italic;">
                    <?php echo e(__('Write Your Card')); ?>

                </h2>
                <p class="text-sm sm:text-base text-[#6d2857] font-medium">
                    <?php echo e(__('Add a personal message to your bouquet')); ?>

                </p>
            </div>

            
            <div class="msg-layout w-full">

                
                <div class="flex flex-col items-center lg:sticky lg:top-6">
                    <div
                        id="card-preview"
                        class="rounded-2xl border-[6px] shadow-[0_20px_50px_rgba(91,33,182,0.18)]
                               relative overflow-hidden flex flex-col p-6 sm:p-8
                               justify-between transition-colors duration-500"
                        style="background:linear-gradient(135deg,#fce4ec,#f8bbd0);
                               border-color:rgba(248,187,208,0.8);
                               color:#880e4f;"
                    >
                        
                        <div id="corner-tl"
                             class="absolute top-3 left-3 w-5 h-5 pointer-events-none"
                             style="border-top:2px solid currentColor;border-left:2px solid currentColor;opacity:0.35;display:none;"></div>
                        <div id="corner-tr"
                             class="absolute top-3 right-3 w-5 h-5 pointer-events-none"
                             style="border-top:2px solid currentColor;border-right:2px solid currentColor;opacity:0.35;display:none;"></div>
                        <div id="corner-bl"
                             class="absolute bottom-3 left-3 w-5 h-5 pointer-events-none"
                             style="border-bottom:2px solid currentColor;border-left:2px solid currentColor;opacity:0.35;display:none;"></div>
                        <div id="corner-br"
                             class="absolute bottom-3 right-3 w-5 h-5 pointer-events-none"
                             style="border-bottom:2px solid currentColor;border-right:2px solid currentColor;opacity:0.35;display:none;"></div>

                        
                        <div class="flex flex-col items-start">
                            <span class="text-xl italic opacity-75"
                                  style="font-family:'Brush Script MT','Segoe Script',cursive;">
                                <?php echo e(__('To:')); ?>

                            </span>
                            <p id="preview-to"
                               class="mt-0.5 text-base font-semibold truncate w-full opacity-90">
                                &nbsp;
                            </p>
                        </div>

                        
                        <div class="flex-1 flex items-start justify-center w-full my-3 overflow-hidden px-1 pt-2">
                            <p id="preview-message"
                               class="w-full text-center text-sm italic leading-relaxed opacity-55">
                                <?php echo e(__('Your message here...')); ?>

                            </p>
                        </div>

                        
                        <div class="flex flex-col items-end">
                            <p id="preview-from"
                               class="text-xl italic w-full text-right opacity-75"
                               style="font-family:'Brush Script MT','Segoe Script',cursive;">
                                <?php echo e(__('With love, ...')); ?>

                            </p>
                        </div>
                    </div>

                    
                    <p id="card-style-label" class="text-xs text-[#a89588] mt-2 font-medium"></p>
                </div>

                
                <div class="flex flex-col gap-6 min-w-0 w-full">

                    
                    <div class="flex flex-col gap-2">
                        <label for="recipient"
                               class="text-sm font-semibold text-[#6d2857] pl-1">
                            <?php echo e(__("Recipient's Name")); ?>

                        </label>
                        <input
                            id="recipient"
                            type="text"
                            placeholder="<?php echo e(__('Who is this for?')); ?>"
                            maxlength="60"
                            class="w-full px-5 py-3.5 rounded-2xl border-2 border-[#ddd6fe]
                                   bg-white text-[#2d1532] placeholder:text-gray-300
                                   focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40
                                   focus:border-[#8b5cf6] transition-all text-sm"
                        />
                    </div>

                    
                    <div class="flex flex-col gap-0">
                        <label for="message-editor"
                               class="text-sm font-semibold text-[#6d2857] pl-1 mb-2">
                            <?php echo e(__('Your Message')); ?>

                        </label>

                        
                        <div class="fmt-toolbar" role="toolbar" aria-label="<?php echo e(__('Text formatting')); ?>">
                            <button type="button" class="fmt-btn" data-cmd="bold" title="<?php echo e(__('Bold (Ctrl+B)')); ?>"><b>B</b></button>
                            <button type="button" class="fmt-btn" data-cmd="italic" title="<?php echo e(__('Italic (Ctrl+I)')); ?>"><i>I</i></button>
                            <button type="button" class="fmt-btn" data-cmd="strikeThrough" title="<?php echo e(__('Strikethrough')); ?>"><s>S</s></button>
                            <button type="button" class="fmt-btn" data-cmd="underline" title="<?php echo e(__('Underline (Ctrl+U)')); ?>"><u>U</u></button>
                            <div class="fmt-sep"></div>
                            <button type="button" class="fmt-btn" id="btn-clear-fmt" title="<?php echo e(__('Clear formatting')); ?>"
                                    style="font-size:11px; font-weight:700; letter-spacing:-.5px;">Aa</button>
                        </div>

                        
                        <div id="message-editor"
                             contenteditable="true"
                             data-placeholder="<?php echo e(__('Write something sweet...')); ?>"
                             spellcheck="true"></div>

                        
                        <textarea id="message" name="message" class="hidden" maxlength="600"></textarea>

                        <p id="char-count" class="text-right text-xs text-[#b3a7c2] mt-1">0/300</p>
                    </div>

                    
                    <div class="flex flex-col gap-2">
                        <label for="sender"
                               class="text-sm font-semibold text-[#6d2857] pl-1">
                            <?php echo e(__('Your Name')); ?>

                        </label>
                        <input
                            id="sender"
                            type="text"
                            placeholder="<?php echo e(__('From...')); ?>"
                            maxlength="60"
                            class="w-full px-5 py-3.5 rounded-2xl border-2 border-[#ddd6fe]
                                   bg-white text-[#2d1532] placeholder:text-gray-300
                                   focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40
                                   focus:border-[#8b5cf6] transition-all text-sm"
                        />
                    </div>

                    
                    <div class="flex items-center justify-center gap-5 mt-2">
                        <a href="<?php echo e(route('pick.card')); ?>"
                           class="inline-flex items-center justify-center gap-2 px-10 py-3 rounded-full
                                  text-sm font-semibold text-[#8b5cf6]
                                  bg-white border-2 border-[#c4b5fd] hover:bg-[#f5f3ff]
                                  shadow-md transition-all duration-200">
                            <?php echo e(__('← Back')); ?>

                        </a>
                        <button id="btn-next" type="button"
                                class="inline-flex items-center justify-center gap-2 px-10 py-3 rounded-full
                                       text-sm font-semibold text-white
                                       bg-[#8b5cf6] hover:bg-[#7c3aed]
                                       shadow-[0_8px_20px_rgba(139,92,246,0.28)]
                                       hover:-translate-y-0.5 transition-all duration-200">
                            <?php echo e(__('Next →')); ?>

                        </button>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const recipientInput = document.getElementById('recipient');
        const editor         = document.getElementById('message-editor');
        const hiddenMsg      = document.getElementById('message');
        const senderInput    = document.getElementById('sender');
        const charCount      = document.getElementById('char-count');

        const previewTo      = document.getElementById('preview-to');
        const previewMessage = document.getElementById('preview-message');
        const previewFrom    = document.getElementById('preview-from');
        const cardPreview    = document.getElementById('card-preview');
        const cardLabel      = document.getElementById('card-style-label');

        // ── Apply card style ──────────────────────────────────────────
        (function () {
            var bg    = sessionStorage.getItem('gb_card_bg');
            var color = sessionStorage.getItem('gb_card_color');
            var label = sessionStorage.getItem('gb_card_label');
            var cls   = sessionStorage.getItem('gb_card_class');

            if (bg && color) {
                cardPreview.style.background  = bg;
                cardPreview.style.color       = color;
                cardPreview.style.borderColor = color + '55';
            }
            if (label && cardLabel) cardLabel.textContent = label;

            var isWater = cls === 'style-watercolor';
            ['corner-tl','corner-tr','corner-bl','corner-br'].forEach(function (id) {
                document.getElementById(id).style.display = isWater ? 'block' : 'none';
            });
        })();

        // ── Formatting toolbar ────────────────────────────────────────
        document.querySelectorAll('.fmt-btn[data-cmd]').forEach(function (btn) {
            btn.addEventListener('mousedown', function (e) {
                e.preventDefault(); // keep focus in editor
                document.execCommand(btn.dataset.cmd, false, null);
                updateActiveStates();
                updatePreview();
            });
        });

        document.getElementById('btn-clear-fmt').addEventListener('mousedown', function (e) {
            e.preventDefault();
            document.execCommand('removeFormat', false, null);
            updateActiveStates();
            updatePreview();
        });

        function updateActiveStates() {
            ['bold','italic','strikeThrough','underline'].forEach(function (cmd) {
                var btn = document.querySelector('.fmt-btn[data-cmd="' + cmd + '"]');
                if (btn) btn.classList.toggle('active', document.queryCommandState(cmd));
            });
        }

        editor.addEventListener('keyup', updateActiveStates);
        editor.addEventListener('mouseup', updateActiveStates);

        // ── Live preview ──────────────────────────────────────────────
        function getPlainText(el) {
            // Convert <b>,<i>,<s>,<u> tags to plain text for card preview
            return el.innerHTML
                .replace(/<br\s*\/?>/gi, '\n')
                .replace(/<\/p>/gi, '\n')
                .replace(/<[^>]+>/g, '')
                .replace(/&nbsp;/g, ' ')
                .replace(/&amp;/g, '&')
                .replace(/&lt;/g, '<')
                .replace(/&gt;/g, '>')
                .trim();
        }

        function getHTMLText(el) {
            return el.innerHTML
                .replace(/<br\s*\/?>/gi, '\n')
                .replace(/<\/p>/gi, '\n')
                .replace(/<p[^>]*>/gi, '')
                .trim();
        }

        function charLen(el) {
            return getPlainText(el).length;
        }

        function updatePreview() {
            // To
            var toVal = recipientInput.value.trim();
            previewTo.innerHTML = toVal || '&nbsp;';

            // Message — render HTML in preview so bold/italic shows
            var html = editor.innerHTML.trim();
            if (! html || html === '<br>') {
                previewMessage.textContent = '<?php echo e(__("Your message here...")); ?>';
                previewMessage.style.opacity = '0.45';
                previewMessage.style.fontStyle = 'italic';
            } else {
                // Allow basic formatting tags in preview
                previewMessage.innerHTML = html;
                previewMessage.style.opacity = '0.9';
                previewMessage.style.fontStyle = '';
            }

            // From
            var fromVal = senderInput.value.trim();
            previewFrom.textContent = fromVal ? '<?php echo e(__("With love,")); ?> ' + fromVal : '<?php echo e(__("With love, ...")); ?>';

            // Char count (plain text length)
            var len = charLen(editor);
            charCount.textContent = len + '/300';
            charCount.style.color = len > 300 ? '#e11d48' : '';
        }

        editor.addEventListener('input', updatePreview);
        recipientInput.addEventListener('input', updatePreview);
        senderInput.addEventListener('input', updatePreview);
        updatePreview();

        // ── Next ──────────────────────────────────────────────────────
        document.getElementById('btn-next').addEventListener('click', function () {
            // Sync hidden textarea
            hiddenMsg.value = getHTMLText(editor);

            sessionStorage.setItem('gb_recipient', recipientInput.value.trim() || '<?php echo e(__("Someone")); ?>');
            // Store HTML so the bouquet preview can render formatting
            sessionStorage.setItem('gb_message',   editor.innerHTML.trim() || '');
            sessionStorage.setItem('gb_sender',    senderInput.value.trim() || '<?php echo e(__("My Love")); ?>');
            window.location.href = '<?php echo e(route("pick.theme")); ?>';
        });
    });
    </script>

</body>
</html><?php /**PATH C:\laragon\www\giftifybloom\resources\views\user\pick-message.blade.php ENDPATH**/ ?>