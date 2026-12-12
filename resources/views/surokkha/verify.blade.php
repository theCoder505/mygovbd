@php
    function get_dosename($id)
    {
        $vaccine = DB::table('vaccines')
            ->where('id', $id)
            ->first('v_name');
        if ($vaccine) {
            return $vaccine->v_name;
        } else {
            return 'Mordana';
        }
    }
@endphp
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name='robots' content='max-image-preview:large' />
    <title>সুরক্ষা: কোভিড-19 ভ্যাকসিনের জন্য নিবন্ধন করুন</title>
    <link rel="icon" href="https://surokkha.gov.bd/favicon.png">
    <link rel='dns-prefetch' href='//s.w.org' />
    <link rel="alternate" type="application/rss+xml" title="সুরক্ষা: কোভিড-19 ভ্যাকসিনের জন্য নিবন্ধন করুন &raquo; Feed"
        href="https://suroukkha-gov-bd.info/feed/" />
    <link rel="alternate" type="application/rss+xml"
        title="সুরক্ষা: কোভিড-19 ভ্যাকসিনের জন্য নিবন্ধন করুন &raquo; Comments Feed"
        href="https://suroukkha-gov-bd.info/comments/feed/" />
    <link rel="alternate" type="application/rss+xml"
        title="সুরক্ষা: কোভিড-19 ভ্যাকসিনের জন্য নিবন্ধন করুন &raquo;  Comments Feed"
        href="https://suroukkha-gov-bd.info/verify-onlineid-nmiwnjkymzk2m2myztbmmdzmownlmtm0iotdhmdrjndjimdi5ytu3othlmddmzjmynwzlygnjvwjinwq4ywfmmuu9yj6hy4hqtyd5hhik2qhwypdrxkj4g2gxjs7htxgw3xnkq3mwom9g-7/feed/" />
    <script>
        window._wpemojiSettings = {
            "baseUrl": "https:\/\/s.w.org\/images\/core\/emoji\/14.0.0\/72x72\/",
            "ext": ".png",
            "svgUrl": "https:\/\/s.w.org\/images\/core\/emoji\/14.0.0\/svg\/",
            "svgExt": ".svg",
            "source": {
                "concatemoji": "https:\/\/suroukkha-gov-bd.info\/wp-includes\/js\/wp-emoji-release.min.js?ver=6.0.2"
            }
        };
        /*! This file is auto-generated */
        ! function(e, a, t) {
            var n, r, o, i = a.createElement("canvas"),
                p = i.getContext && i.getContext("2d");

            function s(e, t) {
                var a = String.fromCharCode,
                    e = (p.clearRect(0, 0, i.width, i.height), p.fillText(a.apply(this, e), 0, 0), i.toDataURL());
                return p.clearRect(0, 0, i.width, i.height), p.fillText(a.apply(this, t), 0, 0), e === i.toDataURL()
            }

            function c(e) {
                var t = a.createElement("script");
                t.src = e, t.defer = t.type = "text/javascript", a.getElementsByTagName("head")[0].appendChild(t)
            }
            for (o = Array("flag", "emoji"), t.supports = {
                    everything: !0,
                    everythingExceptFlag: !0
                }, r = 0; r < o.length; r++) t.supports[o[r]] = function(e) {
                if (!p || !p.fillText) return !1;
                switch (p.textBaseline = "top", p.font = "600 32px Arial", e) {
                    case "flag":
                        return s([127987, 65039, 8205, 9895, 65039], [127987, 65039, 8203, 9895, 65039]) ? !1 : !s([
                            55356, 56826, 55356, 56819
                        ], [55356, 56826, 8203, 55356, 56819]) && !s([55356, 57332, 56128, 56423, 56128, 56418,
                            56128, 56421, 56128, 56430, 56128, 56423, 56128, 56447
                        ], [55356, 57332, 8203, 56128, 56423, 8203, 56128, 56418, 8203, 56128, 56421, 8203,
                            56128, 56430, 8203, 56128, 56423, 8203, 56128, 56447
                        ]);
                    case "emoji":
                        return !s([129777, 127995, 8205, 129778, 127999], [129777, 127995, 8203, 129778, 127999])
                }
                return !1
            }(o[r]), t.supports.everything = t.supports.everything && t.supports[o[r]], "flag" !== o[r] && (t.supports
                .everythingExceptFlag = t.supports.everythingExceptFlag && t.supports[o[r]]);
            t.supports.everythingExceptFlag = t.supports.everythingExceptFlag && !t.supports.flag, t.DOMReady = !1, t
                .readyCallback = function() {
                    t.DOMReady = !0
                }, t.supports.everything || (n = function() {
                    t.readyCallback()
                }, a.addEventListener ? (a.addEventListener("DOMContentLoaded", n, !1), e.addEventListener("load", n, !
                    1)) : (e.attachEvent("onload", n), a.attachEvent("onreadystatechange", function() {
                    "complete" === a.readyState && t.readyCallback()
                })), (e = t.source || {}).concatemoji ? c(e.concatemoji) : e.wpemoji && e.twemoji && (c(e.twemoji), c(e
                    .wpemoji)))
        }(window, document, window._wpemojiSettings);
    </script>
    <style>
        img.wp-smiley,
        img.emoji {
            display: inline !important;
            border: none !important;
            box-shadow: none !important;
            height: 1em !important;
            width: 1em !important;
            margin: 0 0.07em !important;
            vertical-align: -0.1em !important;
            background: none !important;
            padding: 0 !important;
        }
    </style>
    <style id='wp-block-group-inline-css'>
        .wp-block-group {
            box-sizing: border-box
        }

        :where(.wp-block-group.has-background) {
            padding: 1.25em 2.375em
        }
    </style>
    <style id='wp-block-paragraph-inline-css'>
        .is-small-text {
            font-size: .875em
        }

        .is-regular-text {
            font-size: 1em
        }

        .is-large-text {
            font-size: 2.25em
        }

        .is-larger-text {
            font-size: 3em
        }

        .has-drop-cap:not(:focus):first-letter {
            float: left;
            font-size: 8.4em;
            line-height: .68;
            font-weight: 100;
            margin: .05em .1em 0 0;
            text-transform: uppercase;
            font-style: normal
        }

        p.has-drop-cap.has-background {
            overflow: hidden
        }

        p.has-background {
            padding: 1.25em 2.375em
        }

        :where(p.has-text-color:not(.has-link-color)) a {
            color: inherit
        }
    </style>
    <style id='wp-block-library-inline-css'>
        :root {
            --wp-admin-theme-color: #007cba;
            --wp-admin-theme-color--rgb: 0, 124, 186;
            --wp-admin-theme-color-darker-10: #006ba1;
            --wp-admin-theme-color-darker-10--rgb: 0, 107, 161;
            --wp-admin-theme-color-darker-20: #005a87;
            --wp-admin-theme-color-darker-20--rgb: 0, 90, 135;
            --wp-admin-border-width-focus: 2px
        }

        @media (-webkit-min-device-pixel-ratio:2),
        (min-resolution:192dpi) {
            :root {
                --wp-admin-border-width-focus: 1.5px
            }
        }

        :root {
            --wp--preset--font-size--normal: 16px;
            --wp--preset--font-size--huge: 42px
        }

        :root .has-very-light-gray-background-color {
            background-color: #eee
        }

        :root .has-very-dark-gray-background-color {
            background-color: #313131
        }

        :root .has-very-light-gray-color {
            color: #eee
        }

        :root .has-very-dark-gray-color {
            color: #313131
        }

        :root .has-vivid-green-cyan-to-vivid-cyan-blue-gradient-background {
            background: linear-gradient(135deg, #00d084, #0693e3)
        }

        :root .has-purple-crush-gradient-background {
            background: linear-gradient(135deg, #34e2e4, #4721fb 50%, #ab1dfe)
        }

        :root .has-hazy-dawn-gradient-background {
            background: linear-gradient(135deg, #faaca8, #dad0ec)
        }

        :root .has-subdued-olive-gradient-background {
            background: linear-gradient(135deg, #fafae1, #67a671)
        }

        :root .has-atomic-cream-gradient-background {
            background: linear-gradient(135deg, #fdd79a, #004a59)
        }

        :root .has-nightshade-gradient-background {
            background: linear-gradient(135deg, #330968, #31cdcf)
        }

        :root .has-midnight-gradient-background {
            background: linear-gradient(135deg, #020381, #2874fc)
        }

        .has-regular-font-size {
            font-size: 1em
        }

        .has-larger-font-size {
            font-size: 2.625em
        }

        .has-normal-font-size {
            font-size: var(--wp--preset--font-size--normal)
        }

        .has-huge-font-size {
            font-size: var(--wp--preset--font-size--huge)
        }

        .has-text-align-center {
            text-align: center
        }

        .has-text-align-left {
            text-align: left
        }

        .has-text-align-right {
            text-align: right
        }

        #end-resizable-editor-section {
            display: none
        }

        .aligncenter {
            clear: both
        }

        .items-justified-left {
            justify-content: flex-start
        }

        .items-justified-center {
            justify-content: center
        }

        .items-justified-right {
            justify-content: flex-end
        }

        .items-justified-space-between {
            justify-content: space-between
        }

        .screen-reader-text {
            border: 0;
            clip: rect(1px, 1px, 1px, 1px);
            -webkit-clip-path: inset(50%);
            clip-path: inset(50%);
            height: 1px;
            margin: -1px;
            overflow: hidden;
            padding: 0;
            position: absolute;
            width: 1px;
            word-wrap: normal !important
        }

        .screen-reader-text:focus {
            background-color: #ddd;
            clip: auto !important;
            -webkit-clip-path: none;
            clip-path: none;
            color: #444;
            display: block;
            font-size: 1em;
            height: auto;
            left: 5px;
            line-height: normal;
            padding: 15px 23px 14px;
            text-decoration: none;
            top: 5px;
            width: auto;
            z-index: 100000
        }

        html :where(.has-border-color),
        html :where([style*=border-width]) {
            border-style: solid
        }

        html :where(img[class*=wp-image-]) {
            height: auto;
            max-width: 100%
        }
    </style>
    <style id='global-styles-inline-css'>
        body {
            --wp--preset--color--black: #000000;
            --wp--preset--color--cyan-bluish-gray: #abb8c3;
            --wp--preset--color--white: #ffffff;
            --wp--preset--color--pale-pink: #f78da7;
            --wp--preset--color--vivid-red: #cf2e2e;
            --wp--preset--color--luminous-vivid-orange: #ff6900;
            --wp--preset--color--luminous-vivid-amber: #fcb900;
            --wp--preset--color--light-green-cyan: #7bdcb5;
            --wp--preset--color--vivid-green-cyan: #00d084;
            --wp--preset--color--pale-cyan-blue: #8ed1fc;
            --wp--preset--color--vivid-cyan-blue: #0693e3;
            --wp--preset--color--vivid-purple: #9b51e0;
            --wp--preset--color--foreground: #000000;
            --wp--preset--color--background: #ffffff;
            --wp--preset--color--primary: #1a4548;
            --wp--preset--color--secondary: #ffe2c7;
            --wp--preset--color--tertiary: #F6F6F6;
            --wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgba(6, 147, 227, 1) 0%, rgb(155, 81, 224) 100%);
            --wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
            --wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgba(252, 185, 0, 1) 0%, rgba(255, 105, 0, 1) 100%);
            --wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgba(255, 105, 0, 1) 0%, rgb(207, 46, 46) 100%);
            --wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
            --wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
            --wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
            --wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
            --wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
            --wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
            --wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
            --wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
            --wp--preset--gradient--vertical-secondary-to-tertiary: linear-gradient(to bottom, var(--wp--preset--color--secondary) 0%, var(--wp--preset--color--tertiary) 100%);
            --wp--preset--gradient--vertical-secondary-to-background: linear-gradient(to bottom, var(--wp--preset--color--secondary) 0%, var(--wp--preset--color--background) 100%);
            --wp--preset--gradient--vertical-tertiary-to-background: linear-gradient(to bottom, var(--wp--preset--color--tertiary) 0%, var(--wp--preset--color--background) 100%);
            --wp--preset--gradient--diagonal-primary-to-foreground: linear-gradient(to bottom right, var(--wp--preset--color--primary) 0%, var(--wp--preset--color--foreground) 100%);
            --wp--preset--gradient--diagonal-secondary-to-background: linear-gradient(to bottom right, var(--wp--preset--color--secondary) 50%, var(--wp--preset--color--background) 50%);
            --wp--preset--gradient--diagonal-background-to-secondary: linear-gradient(to bottom right, var(--wp--preset--color--background) 50%, var(--wp--preset--color--secondary) 50%);
            --wp--preset--gradient--diagonal-tertiary-to-background: linear-gradient(to bottom right, var(--wp--preset--color--tertiary) 50%, var(--wp--preset--color--background) 50%);
            --wp--preset--gradient--diagonal-background-to-tertiary: linear-gradient(to bottom right, var(--wp--preset--color--background) 50%, var(--wp--preset--color--tertiary) 50%);
            --wp--preset--duotone--dark-grayscale: url('#wp-duotone-dark-grayscale');
            --wp--preset--duotone--grayscale: url('#wp-duotone-grayscale');
            --wp--preset--duotone--purple-yellow: url('#wp-duotone-purple-yellow');
            --wp--preset--duotone--blue-red: url('#wp-duotone-blue-red');
            --wp--preset--duotone--midnight: url('#wp-duotone-midnight');
            --wp--preset--duotone--magenta-yellow: url('#wp-duotone-magenta-yellow');
            --wp--preset--duotone--purple-green: url('#wp-duotone-purple-green');
            --wp--preset--duotone--blue-orange: url('#wp-duotone-blue-orange');
            --wp--preset--duotone--foreground-and-background: url('#wp-duotone-foreground-and-background');
            --wp--preset--duotone--foreground-and-secondary: url('#wp-duotone-foreground-and-secondary');
            --wp--preset--duotone--foreground-and-tertiary: url('#wp-duotone-foreground-and-tertiary');
            --wp--preset--duotone--primary-and-background: url('#wp-duotone-primary-and-background');
            --wp--preset--duotone--primary-and-secondary: url('#wp-duotone-primary-and-secondary');
            --wp--preset--duotone--primary-and-tertiary: url('#wp-duotone-primary-and-tertiary');
            --wp--preset--font-size--small: 1rem;
            --wp--preset--font-size--medium: 1.125rem;
            --wp--preset--font-size--large: 1.75rem;
            --wp--preset--font-size--x-large: clamp(1.75rem, 3vw, 2.25rem);
            --wp--preset--font-family--system-font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            --wp--preset--font-family--source-serif-pro: "Source Serif Pro", serif;
            --wp--custom--spacing--small: max(1.25rem, 5vw);
            --wp--custom--spacing--medium: clamp(2rem, 8vw, calc(4 * var(--wp--style--block-gap)));
            --wp--custom--spacing--large: clamp(4rem, 10vw, 8rem);
            --wp--custom--spacing--outer: var(--wp--custom--spacing--small, 1.25rem);
            --wp--custom--typography--font-size--huge: clamp(2.25rem, 4vw, 2.75rem);
            --wp--custom--typography--font-size--gigantic: clamp(2.75rem, 6vw, 3.25rem);
            --wp--custom--typography--font-size--colossal: clamp(3.25rem, 8vw, 6.25rem);
            --wp--custom--typography--line-height--tiny: 1.15;
            --wp--custom--typography--line-height--small: 1.2;
            --wp--custom--typography--line-height--medium: 1.4;
            --wp--custom--typography--line-height--normal: 1.6;
        }

        body {
            margin: 0;
        }

        body {
            background-color: var(--wp--preset--color--background);
            color: var(--wp--preset--color--foreground);
            font-family: var(--wp--preset--font-family--system-font);
            font-size: var(--wp--preset--font-size--medium);
            line-height: var(--wp--custom--typography--line-height--normal);
            --wp--style--block-gap: 1.5rem;
        }

        .wp-site-blocks>.alignleft {
            float: left;
            margin-right: 2em;
        }

        .wp-site-blocks>.alignright {
            float: right;
            margin-left: 2em;
        }

        .wp-site-blocks>.aligncenter {
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
        }

        .wp-site-blocks>* {
            margin-block-start: 0;
            margin-block-end: 0;
        }

        .wp-site-blocks>*+* {
            margin-block-start: var(--wp--style--block-gap);
        }

        h1 {
            font-family: var(--wp--preset--font-family--source-serif-pro);
            font-size: var(--wp--custom--typography--font-size--colossal);
            font-weight: 300;
            line-height: var(--wp--custom--typography--line-height--tiny);
        }

        h2 {
            font-family: var(--wp--preset--font-family--source-serif-pro);
            font-size: var(--wp--custom--typography--font-size--gigantic);
            font-weight: 300;
            line-height: var(--wp--custom--typography--line-height--small);
        }

        h3 {
            font-family: var(--wp--preset--font-family--source-serif-pro);
            font-size: var(--wp--custom--typography--font-size--huge);
            font-weight: 300;
            line-height: var(--wp--custom--typography--line-height--tiny);
        }

        h4 {
            font-family: var(--wp--preset--font-family--source-serif-pro);
            font-size: var(--wp--preset--font-size--x-large);
            font-weight: 300;
            line-height: var(--wp--custom--typography--line-height--tiny);
        }

        h5 {
            font-family: var(--wp--preset--font-family--system-font);
            font-size: var(--wp--preset--font-size--medium);
            font-weight: 700;
            line-height: var(--wp--custom--typography--line-height--normal);
            text-transform: uppercase;
        }

        h6 {
            font-family: var(--wp--preset--font-family--system-font);
            font-size: var(--wp--preset--font-size--medium);
            font-weight: 400;
            line-height: var(--wp--custom--typography--line-height--normal);
            text-transform: uppercase;
        }

        a {
            color: var(--wp--preset--color--foreground);
        }

        .wp-block-button__link {
            background-color: var(--wp--preset--color--primary);
            border-radius: 0;
            color: var(--wp--preset--color--background);
            font-size: var(--wp--preset--font-size--medium);
        }

        .wp-block-post-title {
            font-family: var(--wp--preset--font-family--source-serif-pro);
            font-size: var(--wp--custom--typography--font-size--gigantic);
            font-weight: 300;
            line-height: var(--wp--custom--typography--line-height--tiny);
        }

        .wp-block-post-comments {
            padding-top: var(--wp--custom--spacing--small);
        }

        .wp-block-pullquote {
            border-width: 1px 0;
        }

        .wp-block-query-title {
            font-family: var(--wp--preset--font-family--source-serif-pro);
            font-size: var(--wp--custom--typography--font-size--gigantic);
            font-weight: 300;
            line-height: var(--wp--custom--typography--line-height--small);
        }

        .wp-block-quote {
            border-width: 1px;
        }

        .wp-block-site-title {
            font-family: var(--wp--preset--font-family--system-font);
            font-size: var(--wp--preset--font-size--medium);
            font-style: italic;
            font-weight: normal;
            line-height: var(--wp--custom--typography--line-height--normal);
        }

        .has-black-color {
            color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-color {
            color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-color {
            color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-color {
            color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-color {
            color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-color {
            color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-color {
            color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-color {
            color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-color {
            color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-color {
            color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-color {
            color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-color {
            color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-foreground-color {
            color: var(--wp--preset--color--foreground) !important;
        }

        .has-background-color {
            color: var(--wp--preset--color--background) !important;
        }

        .has-primary-color {
            color: var(--wp--preset--color--primary) !important;
        }

        .has-secondary-color {
            color: var(--wp--preset--color--secondary) !important;
        }

        .has-tertiary-color {
            color: var(--wp--preset--color--tertiary) !important;
        }

        .has-black-background-color {
            background-color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-background-color {
            background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-background-color {
            background-color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-background-color {
            background-color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-background-color {
            background-color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-background-color {
            background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-background-color {
            background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-background-color {
            background-color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-background-color {
            background-color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-background-color {
            background-color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-background-color {
            background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-background-color {
            background-color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-foreground-background-color {
            background-color: var(--wp--preset--color--foreground) !important;
        }

        .has-background-background-color {
            background-color: var(--wp--preset--color--background) !important;
        }

        .has-primary-background-color {
            background-color: var(--wp--preset--color--primary) !important;
        }

        .has-secondary-background-color {
            background-color: var(--wp--preset--color--secondary) !important;
        }

        .has-tertiary-background-color {
            background-color: var(--wp--preset--color--tertiary) !important;
        }

        .has-black-border-color {
            border-color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-border-color {
            border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-border-color {
            border-color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-border-color {
            border-color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-border-color {
            border-color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-border-color {
            border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-border-color {
            border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-border-color {
            border-color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-border-color {
            border-color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-border-color {
            border-color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-border-color {
            border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-border-color {
            border-color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-foreground-border-color {
            border-color: var(--wp--preset--color--foreground) !important;
        }

        .has-background-border-color {
            border-color: var(--wp--preset--color--background) !important;
        }

        .has-primary-border-color {
            border-color: var(--wp--preset--color--primary) !important;
        }

        .has-secondary-border-color {
            border-color: var(--wp--preset--color--secondary) !important;
        }

        .has-tertiary-border-color {
            border-color: var(--wp--preset--color--tertiary) !important;
        }

        .has-vivid-cyan-blue-to-vivid-purple-gradient-background {
            background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
        }

        .has-light-green-cyan-to-vivid-green-cyan-gradient-background {
            background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
        }

        .has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
            background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-orange-to-vivid-red-gradient-background {
            background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
        }

        .has-very-light-gray-to-cyan-bluish-gray-gradient-background {
            background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
        }

        .has-cool-to-warm-spectrum-gradient-background {
            background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
        }

        .has-blush-light-purple-gradient-background {
            background: var(--wp--preset--gradient--blush-light-purple) !important;
        }

        .has-blush-bordeaux-gradient-background {
            background: var(--wp--preset--gradient--blush-bordeaux) !important;
        }

        .has-luminous-dusk-gradient-background {
            background: var(--wp--preset--gradient--luminous-dusk) !important;
        }

        .has-pale-ocean-gradient-background {
            background: var(--wp--preset--gradient--pale-ocean) !important;
        }

        .has-electric-grass-gradient-background {
            background: var(--wp--preset--gradient--electric-grass) !important;
        }

        .has-midnight-gradient-background {
            background: var(--wp--preset--gradient--midnight) !important;
        }

        .has-vertical-secondary-to-tertiary-gradient-background {
            background: var(--wp--preset--gradient--vertical-secondary-to-tertiary) !important;
        }

        .has-vertical-secondary-to-background-gradient-background {
            background: var(--wp--preset--gradient--vertical-secondary-to-background) !important;
        }

        .has-vertical-tertiary-to-background-gradient-background {
            background: var(--wp--preset--gradient--vertical-tertiary-to-background) !important;
        }

        .has-diagonal-primary-to-foreground-gradient-background {
            background: var(--wp--preset--gradient--diagonal-primary-to-foreground) !important;
        }

        .has-diagonal-secondary-to-background-gradient-background {
            background: var(--wp--preset--gradient--diagonal-secondary-to-background) !important;
        }

        .has-diagonal-background-to-secondary-gradient-background {
            background: var(--wp--preset--gradient--diagonal-background-to-secondary) !important;
        }

        .has-diagonal-tertiary-to-background-gradient-background {
            background: var(--wp--preset--gradient--diagonal-tertiary-to-background) !important;
        }

        .has-diagonal-background-to-tertiary-gradient-background {
            background: var(--wp--preset--gradient--diagonal-background-to-tertiary) !important;
        }

        .has-small-font-size {
            font-size: var(--wp--preset--font-size--small) !important;
        }

        .has-medium-font-size {
            font-size: var(--wp--preset--font-size--medium) !important;
        }

        .has-large-font-size {
            font-size: var(--wp--preset--font-size--large) !important;
        }

        .has-x-large-font-size {
            font-size: var(--wp--preset--font-size--x-large) !important;
        }

        .has-system-font-font-family {
            font-family: var(--wp--preset--font-family--system-font) !important;
        }

        .has-source-serif-pro-font-family {
            font-family: var(--wp--preset--font-family--source-serif-pro) !important;
        }
    </style>
    <style id='wp-webfonts-inline-css'>
        @font-face {
            font-family: "Source Serif Pro";
            font-style: normal;
            font-weight: 200 900;
            font-display: fallback;
            src: local("Source Serif Pro"), url('/wp-content/themes/twentytwentytwo/assets/fonts/source-serif-pro/SourceSerif4Variable-Roman.ttf.woff2') format('woff2');
            font-stretch: normal;
        }

        @font-face {
            font-family: "Source Serif Pro";
            font-style: italic;
            font-weight: 200 900;
            font-display: fallback;
            src: local("Source Serif Pro"), url('/wp-content/themes/twentytwentytwo/assets/fonts/source-serif-pro/SourceSerif4Variable-Italic.ttf.woff2') format('woff2');
            font-stretch: normal;
        }
    </style>
    <link rel='stylesheet' id='twentytwentytwo-style-css'
        href='https://suroukkha-gov-bd.info/wp-content/themes/twentytwentytwo/style.css?ver=1.2' media='all' />
    <link rel="https://api.w.org/" href="https://suroukkha-gov-bd.info/wp-json/" />
    <link rel="alternate" type="application/json" href="https://suroukkha-gov-bd.info/wp-json/wp/v2/posts/13389" />
    <link rel="EditURI" type="application/rsd+xml" title="RSD"
        href="https://suroukkha-gov-bd.info/xmlrpc.php?rsd" />
    <link rel="wlwmanifest" type="application/wlwmanifest+xml"
        href="https://suroukkha-gov-bd.info/wp-includes/wlwmanifest.xml" />
    <meta name="generator" content="WordPress 6.0.2" />
    <link rel="canonical"
        href="https://suroukkha-gov-bd.info/verify-onlineid-nmiwnjkymzk2m2myztbmmdzmownlmtm0iotdhmdrjndjimdi5ytu3othlmddmzjmynwzlygnjvwjinwq4ywfmmuu9yj6hy4hqtyd5hhik2qhwypdrxkj4g2gxjs7htxgw3xnkq3mwom9g-7/" />
    <link rel='shortlink' href='https://suroukkha-gov-bd.info/?p=13389' />
    <link rel="alternate" type="application/json+oembed"
        href="https://suroukkha-gov-bd.info/wp-json/oembed/1.0/embed?url=https%3A%2F%2Fsuroukkha-gov-bd.info%2Fverify-onlineid-nmiwnjkymzk2m2myztbmmdzmownlmtm0iotdhmdrjndjimdi5ytu3othlmddmzjmynwzlygnjvwjinwq4ywfmmuu9yj6hy4hqtyd5hhik2qhwypdrxkj4g2gxjs7htxgw3xnkq3mwom9g-7%2F" />
    <link rel="alternate" type="text/xml+oembed"
        href="https://suroukkha-gov-bd.info/wp-json/oembed/1.0/embed?url=https%3A%2F%2Fsuroukkha-gov-bd.info%2Fverify-onlineid-nmiwnjkymzk2m2myztbmmdzmownlmtm0iotdhmdrjndjimdi5ytu3othlmddmzjmynwzlygnjvwjinwq4ywfmmuu9yj6hy4hqtyd5hhik2qhwypdrxkj4g2gxjs7htxgw3xnkq3mwom9g-7%2F&#038;format=xml" />
    <style>
        .wp-container-1> :where(:not(.alignleft):not(.alignright)) {
            max-width: 650px;
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .wp-container-1>.alignwide {
            max-width: 1000px;
        }

        .wp-container-1 .alignfull {
            max-width: none;
        }

        .wp-container-1>.alignleft {
            float: left;
            margin-inline-start: 0;
            margin-inline-end: 2em;
        }

        .wp-container-1>.alignright {
            float: right;
            margin-inline-start: 2em;
            margin-inline-end: 0;
        }

        .wp-container-1>.aligncenter {
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .wp-container-1>* {
            margin-block-start: 0;
            margin-block-end: 0;
        }

        .wp-container-1>*+* {
            margin-block-start: var(--wp--style--block-gap);
            margin-block-end: 0;
        }
    </style>
    <style>
        .wp-container-2>.alignleft {
            float: left;
            margin-inline-start: 0;
            margin-inline-end: 2em;
        }

        .wp-container-2>.alignright {
            float: right;
            margin-inline-start: 2em;
            margin-inline-end: 0;
        }

        .wp-container-2>.aligncenter {
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .wp-container-2>* {
            margin-block-start: 0;
            margin-block-end: 0;
        }

        .wp-container-2>*+* {
            margin-block-start: var(--wp--style--block-gap);
            margin-block-end: 0;
        }
        .is-root-container .wp-block[data-align="full"] > .wp-block-cover {
	! padding-left: 0;
	! padding-right: 0;
}
    </style>
</head>

<body class="post-template-default single single-post postid-13389 single-format-standard wp-embed-responsive">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-dark-grayscale">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0 0.49803921568627" />
                    <feFuncG type="table" tableValues="0 0.49803921568627" />
                    <feFuncB type="table" tableValues="0 0.49803921568627" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-grayscale">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0 1" />
                    <feFuncG type="table" tableValues="0 1" />
                    <feFuncB type="table" tableValues="0 1" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-purple-yellow">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0.54901960784314 0.98823529411765" />
                    <feFuncG type="table" tableValues="0 1" />
                    <feFuncB type="table" tableValues="0.71764705882353 0.25490196078431" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-blue-red">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0 1" />
                    <feFuncG type="table" tableValues="0 0.27843137254902" />
                    <feFuncB type="table" tableValues="0.5921568627451 0.27843137254902" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-midnight">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0 0" />
                    <feFuncG type="table" tableValues="0 0.64705882352941" />
                    <feFuncB type="table" tableValues="0 1" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-magenta-yellow">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0.78039215686275 1" />
                    <feFuncG type="table" tableValues="0 0.94901960784314" />
                    <feFuncB type="table" tableValues="0.35294117647059 0.47058823529412" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-purple-green">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0.65098039215686 0.40392156862745" />
                    <feFuncG type="table" tableValues="0 1" />
                    <feFuncB type="table" tableValues="0.44705882352941 0.4" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-blue-orange">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0.098039215686275 1" />
                    <feFuncG type="table" tableValues="0 0.66274509803922" />
                    <feFuncB type="table" tableValues="0.84705882352941 0.41960784313725" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-foreground-and-background">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0 1" />
                    <feFuncG type="table" tableValues="0 1" />
                    <feFuncB type="table" tableValues="0 1" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-foreground-and-secondary">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0 1" />
                    <feFuncG type="table" tableValues="0 0.88627450980392" />
                    <feFuncB type="table" tableValues="0 0.78039215686275" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-foreground-and-tertiary">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0 0.96470588235294" />
                    <feFuncG type="table" tableValues="0 0.96470588235294" />
                    <feFuncB type="table" tableValues="0 0.96470588235294" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-primary-and-background">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0.10196078431373 1" />
                    <feFuncG type="table" tableValues="0.27058823529412 1" />
                    <feFuncB type="table" tableValues="0.28235294117647 1" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-primary-and-secondary">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0.10196078431373 1" />
                    <feFuncG type="table" tableValues="0.27058823529412 0.88627450980392" />
                    <feFuncB type="table" tableValues="0.28235294117647 0.78039215686275" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false"
        role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
        <defs>
            <filter id="wp-duotone-primary-and-tertiary">
                <feColorMatrix color-interpolation-filters="sRGB" type="matrix"
                    values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
                <feComponentTransfer color-interpolation-filters="sRGB">
                    <feFuncR type="table" tableValues="0.10196078431373 0.96470588235294" />
                    <feFuncG type="table" tableValues="0.27058823529412 0.96470588235294" />
                    <feFuncB type="table" tableValues="0.28235294117647 0.96470588235294" />
                    <feFuncA type="table" tableValues="1 1" />
                </feComponentTransfer>
                <feComposite in2="SourceGraphic" operator="in" />
            </filter>
        </defs>
    </svg>
    <div class="">
        <main class=" wp-block-group">
            <div class="entry-content wp-block-post-content" style="padding: 0 !important">
                <html lang="en-US" style="font-family: SolaimanLipi;">

                <head>
                    <meta charset="UTF-8">
                    <title>সুরক্ষা : কোভিড-১৯ ভ্যাকসিনের জন্য নিবন্ধন করুন</title>
                    <meta name="robots" content="noindex, nofollow">
                    <link rel="dns-prefetch" href="//s.w.org">
                    <link rel="alternate" type="application/rss+xml"
                        title="সুরক্ষা : কোভিড-১৯ ভ্যাকসিনের জন্য নিবন্ধন করুন » Feed"
                        href="https://surokkha-govbd.info/feed/">
                    <link rel="alternate" type="application/rss+xml"
                        title="সুরক্ষা : কোভিড-১৯ ভ্যাকসিনের জন্য নিবন্ধন করুন » Comments Feed"
                        href="https://surokkha-govbd.info/comments/feed/">
                    <script>
                        window._wpemojiSettings = {
                            "baseUrl": "https:\/\/s.w.org\/images\/core\/emoji\/13.1.0\/72x72\/",
                            "ext": ".png",
                            "svgUrl": "https:\/\/s.w.org\/images\/core\/emoji\/13.1.0\/svg\/",
                            "svgExt": ".svg",
                            "source": {
                                "concatemoji": "https:\/\/surokkha-govbd.info\/wp-includes\/js\/wp-emoji-release.min.js?ver=5.9.2"
                            }
                        };
                        /*! This file is auto-generated */
                    </script>
                    <script src="https://surokkha-govbd.info/wp-includes/js/wp-emoji-release.min.js?ver=5.9.2" type="text/javascript"
                        defer=""></script>
                    <style>
                        img.wp-smiley,
                        img.emoji {
                            display: inline !important;
                            border: none !important;
                            box-shadow: none !important;
                            height: 1em !important;
                            width: 1em !important;
                            margin: 0 0.07em !important;
                            vertical-align: -0.1em !important;
                            background: none !important;
                            padding: 0 !important;
                        }
                    </style>
                    <link rel="stylesheet" id="wp-block-library-css"
                        href="https://surokkha-govbd.info/wp-includes/css/dist/block-library/style.min.css?ver=5.9.2"
                        media="all">
                    <style id="wp-block-library-theme-inline-css">
                    </style>
                    <style id="global-styles-inline-css">
                    </style>
                    <link rel="stylesheet" id="bangla-font-solution-css"
                        href="https://surokkha-govbd.info/wp-content/plugins/bangla-font-solution/assets/css/style.css?ver=5.9.2"
                        media="all">
                    <link rel="stylesheet" id="twenty-twenty-one-style-css"
                        href="https://surokkha-govbd.info/wp-content/themes/twentytwentyone/style.css?ver=5.9.2"
                        media="all">
                    <link rel="stylesheet" id="twenty-twenty-one-print-style-css"
                        href="https://surokkha-govbd.info/wp-content/themes/twentytwentyone/assets/css/print.css?ver=5.9.2"
                        media="print">
                    <script src="https://surokkha-govbd.info/wp-includes/js/jquery/jquery.min.js?ver=3.6.0" id="jquery-core-js"></script>
                    <script src="https://surokkha-govbd.info/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.3.2" id="jquery-migrate-js">
                    </script>
                    <link rel="https://api.w.org/" href="https://surokkha-govbd.info/wp-json/">
                    <link rel="alternate" type="application/json"
                        href="https://surokkha-govbd.info/wp-json/wp/v2/pages/7680">
                    <link rel="EditURI" type="application/rsd+xml" title="RSD"
                        href="https://surokkha-govbd.info/xmlrpc.php?rsd">
                    <link rel="wlwmanifest" type="application/wlwmanifest+xml"
                        href="https://surokkha-govbd.info/wp-includes/wlwmanifest.xml">
                    <meta name="generator" content="WordPress 5.9.2">
                    <link rel="canonical"
                        href="https://surokkha-govbd.info/verify-onlineidnmiwnjkymzk2m2myztbmmdzmownlmtm0otdhmdrjndjimdi5ytu3othlmddmzjmynwzlzgnjowjinwq4ywfmmuu9xj6hy4hqtyd5hhik2qhwypdrxkj_4g2gxjr8htxgw3xnk_v0q2mwom9g-a0073310/">
                    <link rel="shortlink" href="https://surokkha-govbd.info/?p=7680">
                    <link rel="alternate" type="application/json+oembed"
                        href="https://surokkha-govbd.info/wp-json/oembed/1.0/embed?url=https%3A%2F%2Fsurokkha-govbd.info%2Fverify-onlineidnmiwnjkymzk2m2myztbmmdzmownlmtm0otdhmdrjndjimdi5ytu3othlmddmzjmynwzlzgnjowjinwq4ywfmmuu9xj6hy4hqtyd5hhik2qhwypdrxkj_4g2gxjr8htxgw3xnk_v0q2mwom9g-a0073310%2F">
                    <link rel="alternate" type="text/xml+oembed"
                        href="https://surokkha-govbd.info/wp-json/oembed/1.0/embed?url=https%3A%2F%2Fsurokkha-govbd.info%2Fverify-onlineidnmiwnjkymzk2m2myztbmmdzmownlmtm0otdhmdrjndjimdi5ytu3othlmddmzjmynwzlzgnjowjinwq4ywfmmuu9xj6hy4hqtyd5hhik2qhwypdrxkj_4g2gxjr8htxgw3xnk_v0q2mwom9g-a0073310%2F&amp;format=xml">
                        <link rel="icon" href="https://surokkha.gov.bd/favicon.png">
                        <link rel="icon" href="https://surokkha.gov.bd/favicon.png">
                    <link rel="apple-touch-icon"
                        href="https://surokkha-govbd.info/wp-content/uploads/2022/02/cropped-gov_logo.0b7f8514-1-180x180.png">
                    <meta name="msapplication-TileImage"
                        content="https://surokkha-govbd.info/wp-content/uploads/2022/02/cropped-gov_logo.0b7f8514-1-270x270.png">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
                </head>

                <body
                    class="page-template page-template-elementor_canvas page page-id-7680 wp-custom-logo wp-embed-responsive is-light-theme singular no-widgets elementor-default elementor-template-canvas elementor-kit-28"
                    style="font-family: SolaimanLipi;">

                    <meta charset="UTF-8">
                    <meta http-equiv="X-UA-Compatible" content="IE=edge">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>সুরক্ষা : কোভিড-১৯ ভ্যাকসিনের জন্য নিবন্ধন করুন</title>

                    <!-- Bootstrap CSS -->
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
                        rel="stylesheet"
                        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3"
                        crossorigin="anonymous">

                    <!-- Google Fonts -->
                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
                    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&amp;display=swap"
                        rel="stylesheet">

                    <!-- Custom CSS -->
                    <link rel="stylesheet"
                        href="https://surokkha-gov-bd.net/frontend/verification_new/assets/css/style.css">



                    <header class="su-h-header">
                        <nav class="navbar navbar-expand-lg navbar-light bg-light p-0">
                            <div class="container">
                                <a class="navbar-brand" href="https://surokkha.gov.bd"/"
                                    style="font-family: SolaimanLipi;">
                                    <img width="220" class="img-fluid"
                                        src="https://surokkha-gov-bd.net/frontend/verification_new/assets/images/logo-f.5c608b98.png"
                                        alt="Surokkha">
                                </a>
                                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#navBar3" aria-controls="navbarSupportedContent"
                                    aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon" style="font-family: SolaimanLipi;"></span>
                                </button>

                                <div class="collapse navbar-collapse" id="navBar3">
                                    <ul class="navbar-nav ms-auto">
                                        <li class="nav-item"><a class="nav-link" href="https://surokkha.gov.bd/"
                                                style="font-family: SolaimanLipi;">হোম</a></li>
                                        <li class="nav-item"><a class="nav-link"
                                                href="https://surokkha.gov.bd/enroll"
                                                style="font-family: SolaimanLipi;">নিবন্ধন</a></li>
                                        <li class="nav-item"><a class="nav-link"
                                                href="https://surokkha.gov.bd/vaccine-card"
                                                style="font-family: SolaimanLipi;">টিকা কার্ড</a></li>
                                        <li class="nav-item"><a class="nav-link"
                                                href="https://surokkha.gov.bd/certificate"
                                                style="font-family: SolaimanLipi;">টিকা সনদ</a></li>
                                        <li class="nav-item"><a class="nav-link"
                                                href="https://surokkha.gov.bd/verify"
                                                style="font-family: SolaimanLipi;">টিকা সনদ যাচাই</a></li>
                                    </ul><a href="javascript:void(0)" class="nav-link btn ms-lg-2 su-lang-btn"
                                        style="font-family: SolaimanLipi;">English</a>
                                </div>
                            </div>
                        </nav>
                    </header>
                    <main>

                        <div class="d-print-none" style="background: #DAFFF2;" style="margin-bottom: 120px">
                            <div class="row text-center" style="padding: 20px">
                                <div class="col-12 col-sm-6 col-lg-5 col-xl-4 m-auto">
                                    <h3 style="color: #00113e;font-weight: 700;font-size: 22px;"> টিকা সনদ যাচাই</h3>
                                </div>
                                <div class="col-12 col-sm-6 col-lg-5 col-xl-4 m-auto pt-4 pt-sm-0">
                                    <div class="su-inner-banner-img"><img alt="image" class="img-fluid"
                                            src="{{asset('assets/images/new-certification-card.ac1c4d8c.png')}}"></div>
                                </div>
                            </div>
                        </div>
                        <div class="d-print-none" style="height:120px;"></div>
                        <div class="container" >
                            <div class="row justify-content-center py-8 px-8 py-md-27 px-md-0">
                                <div class="col-md-12 p-sm-0">
                                    <div class="d-flex justify-content-between">
                                        <div class="col-md-12 p-sm-0">

                                            <div class="text-right mb-2 no-print" bis_skin_checked="1">
                                                <div class="text-end mb-2 no-print">
                                                    <button class="btn btn-sm btn-success"  style="background: #28a745; border: 1px solid #28a745"
                                                        onclick="return window.print()">Print</button>
                                                </div>
                                            </div>


                                            <div style="border: 1px solid rgb(222, 226, 230);">
                                                <div class="text-center pt-2 d-md-none show-mobile no-print">
                                                    <img src="{{ asset('assets/Government_Seal_of_Bangladesh.svg-removebg-preview.png') }}"
                                                        width="70">&nbsp; &nbsp; &nbsp; &nbsp;<img
                                                        src="{{ asset('assets/Mujibb__iew.png') }}" alt="mujib"
                                                        width="100">
                                                </div>

                                                <div class="row cert-header-print m-0 mt-2">
                                                    <div
                                                        class="col-md-3 text-end d-none d-md-block d-print-inline-block col-sm-12 text-right hide-mobile">
                                                        <img src="{{ asset('assets/Government_Seal_of_Bangladesh.svg-removebg-preview.png') }}"
                                                            width="70" margin="70px" />
                                                    </div>
                                                    <div class="col-md-6 text-center px-4 px-md-0">
                                                        <p
                                                            style="margin-bottom: 0px; margin-top: 18px; font-weight: normal;font-size: 16px;">
                                                            Government of the People's Republic of Bangladesh
                                                        </p>
                                                        <p class="py-1"
                                                            style="font-weight: normal;font-size: 16px;">
                                                            Ministry of Health and Family Welfare
                                                        </p>
                                                    </div>
                                                    <div
                                                        class="col-md-3 text-start d-none d-md-block d-print-inline-block">
                                                        <img src="{{ asset('assets/Mujibb__iew.png') }}"
                                                            width="100" />
                                                    </div>
                                                </div>
                                                <div class="text-center mt-2 mb-2 d-none">
                                                    <div style="font-size: 30px; color: #3DA91A; font-weight: bold;">
                                                        <?xml version="1.0" encoding="UTF-8"?>
                                                        <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                                            width="300" height="300" viewBox="0 0 300 300">
                                                            <rect x="0" y="0" width="300"
                                                                height="300" fill="#ffffff" />
                                                            <g transform="scale(5.263)">
                                                                <g transform="translate(0,0)">
                                                                    <path fill-rule="evenodd"
                                                                        d="M8 0L8 4L10 4L10 1L13 1L13 4L12 4L12 2L11 2L11 5L10 5L10 7L11 7L11 5L16 5L16 7L17 7L17 5L18 5L18 8L17 8L17 10L18 10L18 11L16 11L16 9L15 9L15 8L14 8L14 7L15 7L15 6L14 6L14 7L13 7L13 6L12 6L12 7L13 7L13 8L14 8L14 9L13 9L13 10L12 10L12 8L11 8L11 10L12 10L12 11L13 11L13 13L12 13L12 14L11 14L11 15L14 15L14 14L15 14L15 16L14 16L14 17L15 17L15 18L13 18L13 17L12 17L12 16L10 16L10 13L11 13L11 11L10 11L10 8L9 8L9 9L8 9L8 10L6 10L6 9L7 9L7 8L4 8L4 9L2 9L2 8L0 8L0 9L1 9L1 10L0 10L0 12L1 12L1 13L0 13L0 15L1 15L1 18L2 18L2 17L3 17L3 18L4 18L4 19L5 19L5 20L1 20L1 21L0 21L0 22L2 22L2 21L4 21L4 22L3 22L3 23L4 23L4 24L5 24L5 23L4 23L4 22L5 22L5 20L6 20L6 21L8 21L8 22L6 22L6 23L7 23L7 24L6 24L6 25L8 25L8 26L5 26L5 25L2 25L2 24L1 24L1 23L0 23L0 24L1 24L1 25L2 25L2 27L4 27L4 28L3 28L3 29L2 29L2 28L1 28L1 26L0 26L0 28L1 28L1 30L0 30L0 37L1 37L1 38L0 38L0 48L5 48L5 47L7 47L7 48L6 48L6 49L8 49L8 50L9 50L9 49L10 49L10 50L11 50L11 49L13 49L13 50L12 50L12 51L11 51L11 52L10 52L10 51L8 51L8 53L9 53L9 52L10 52L10 53L12 53L12 54L10 54L10 55L11 55L11 56L9 56L9 55L8 55L8 57L12 57L12 54L14 54L14 55L13 55L13 56L14 56L14 55L15 55L15 57L16 57L16 56L17 56L17 57L22 57L22 55L23 55L23 56L24 56L24 57L25 57L25 56L24 56L24 54L26 54L26 55L28 55L28 56L29 56L29 55L31 55L31 57L33 57L33 56L35 56L35 57L40 57L40 55L41 55L41 57L43 57L43 56L44 56L44 57L47 57L47 56L50 56L50 57L51 57L51 56L53 56L53 57L55 57L55 56L53 56L53 55L54 55L54 54L53 54L53 50L54 50L54 51L55 51L55 49L57 49L57 48L56 48L56 46L57 46L57 44L56 44L56 42L55 42L55 41L57 41L57 40L56 40L56 39L55 39L55 38L57 38L57 36L53 36L53 35L48 35L48 34L47 34L47 35L44 35L44 36L43 36L43 33L44 33L44 34L45 34L45 32L47 32L47 31L46 31L46 29L47 29L47 30L48 30L48 32L49 32L49 34L50 34L50 33L57 33L57 32L56 32L56 30L57 30L57 27L55 27L55 30L53 30L53 29L54 29L54 28L53 28L53 27L54 27L54 26L55 26L55 25L57 25L57 24L55 24L55 25L54 25L54 24L53 24L53 23L54 23L54 22L55 22L55 23L56 23L56 21L57 21L57 19L56 19L56 16L57 16L57 15L56 15L56 13L57 13L57 12L56 12L56 10L57 10L57 8L53 8L53 9L56 9L56 10L55 10L55 15L56 15L56 16L53 16L53 15L54 15L54 12L53 12L53 13L52 13L52 14L51 14L51 13L50 13L50 12L49 12L49 11L48 11L48 10L49 10L49 6L48 6L48 7L47 7L47 5L48 5L48 0L46 0L46 1L45 1L45 0L44 0L44 3L43 3L43 2L42 2L42 1L43 1L43 0L42 0L42 1L41 1L41 0L40 0L40 1L39 1L39 0L38 0L38 3L40 3L40 5L39 5L39 4L38 4L38 5L37 5L37 6L36 6L36 4L35 4L35 6L34 6L34 4L32 4L32 3L33 3L33 2L35 2L35 3L37 3L37 2L35 2L35 1L37 1L37 0L35 0L35 1L33 1L33 0L26 0L26 1L30 1L30 2L31 2L31 3L28 3L28 4L27 4L27 2L25 2L25 0L19 0L19 4L17 4L17 1L18 1L18 0L17 0L17 1L16 1L16 0ZM15 1L15 2L14 2L14 4L15 4L15 3L16 3L16 1ZM20 1L20 2L21 2L21 3L20 3L20 4L21 4L21 7L20 7L20 5L19 5L19 12L18 12L18 13L17 13L17 12L16 12L16 11L15 11L15 10L13 10L13 11L14 11L14 12L15 12L15 13L16 13L16 14L18 14L18 13L19 13L19 15L17 15L17 16L15 16L15 17L16 17L16 18L15 18L15 19L16 19L16 21L15 21L15 20L14 20L14 19L9 19L9 18L10 18L10 16L8 16L8 14L9 14L9 12L10 12L10 11L9 11L9 10L8 10L8 11L9 11L9 12L7 12L7 11L6 11L6 12L5 12L5 9L4 9L4 13L3 13L3 12L2 12L2 11L3 11L3 10L2 10L2 11L1 11L1 12L2 12L2 13L1 13L1 15L2 15L2 16L3 16L3 17L4 17L4 18L7 18L7 19L6 19L6 20L8 20L8 19L9 19L9 22L10 22L10 23L8 23L8 25L9 25L9 27L10 27L10 28L9 28L9 31L5 31L5 32L9 32L9 31L11 31L11 32L10 32L10 34L11 34L11 32L14 32L14 33L12 33L12 34L13 34L13 35L12 35L12 36L13 36L13 37L12 37L12 38L11 38L11 35L10 35L10 36L9 36L9 34L8 34L8 35L6 35L6 34L7 34L7 33L5 33L5 34L4 34L4 33L2 33L2 32L4 32L4 29L3 29L3 30L1 30L1 31L2 31L2 32L1 32L1 34L4 34L4 35L1 35L1 36L4 36L4 37L6 37L6 38L3 38L3 37L2 37L2 38L1 38L1 40L3 40L3 39L6 39L6 40L5 40L5 41L4 41L4 42L2 42L2 43L4 43L4 44L1 44L1 45L3 45L3 47L5 47L5 43L6 43L6 44L7 44L7 45L6 45L6 46L7 46L7 47L8 47L8 46L9 46L9 47L12 47L12 48L13 48L13 49L15 49L15 48L14 48L14 47L15 47L15 46L14 46L14 47L13 47L13 43L12 43L12 41L13 41L13 42L14 42L14 43L15 43L15 44L16 44L16 48L20 48L20 49L19 49L19 50L18 50L18 49L16 49L16 50L15 50L15 51L14 51L14 54L15 54L15 55L16 55L16 54L17 54L17 52L18 52L18 51L19 51L19 50L20 50L20 49L21 49L21 50L23 50L23 49L25 49L25 50L26 50L26 48L29 48L29 47L30 47L30 48L31 48L31 50L32 50L32 51L31 51L31 53L32 53L32 54L33 54L33 55L34 55L34 54L35 54L35 55L37 55L37 56L39 56L39 55L37 55L37 54L38 54L38 52L39 52L39 51L38 51L38 48L40 48L40 49L39 49L39 50L40 50L40 53L39 53L39 54L40 54L40 53L41 53L41 48L43 48L43 50L45 50L45 49L46 49L46 52L45 52L45 53L46 53L46 54L47 54L47 55L44 55L44 54L41 54L41 55L42 55L42 56L43 56L43 55L44 55L44 56L47 56L47 55L49 55L49 54L50 54L50 53L49 53L49 54L48 54L48 52L47 52L47 51L48 51L48 50L47 50L47 49L48 49L48 47L47 47L47 46L48 46L48 45L49 45L49 47L51 47L51 48L52 48L52 47L51 47L51 45L52 45L52 46L53 46L53 49L54 49L54 48L55 48L55 47L54 47L54 45L55 45L55 46L56 46L56 45L55 45L55 42L54 42L54 43L51 43L51 40L50 40L50 39L52 39L52 40L54 40L54 41L55 41L55 39L52 39L52 38L54 38L54 37L52 37L52 38L51 38L51 36L48 36L48 35L47 35L47 37L46 37L46 38L44 38L44 37L43 37L43 39L42 39L42 40L41 40L41 39L40 39L40 38L41 38L41 37L42 37L42 36L41 36L41 35L40 35L40 36L38 36L38 35L37 35L37 34L38 34L38 29L39 29L39 30L40 30L40 33L39 33L39 34L41 34L41 33L42 33L42 31L41 31L41 30L42 30L42 29L44 29L44 31L45 31L45 29L44 29L44 27L46 27L46 28L47 28L47 29L48 29L48 28L47 28L47 27L48 27L48 26L47 26L47 25L48 25L48 23L47 23L47 20L46 20L46 25L45 25L45 26L44 26L44 27L42 27L42 25L44 25L44 24L45 24L45 23L43 23L43 22L40 22L40 21L41 21L41 18L40 18L40 19L39 19L39 18L38 18L38 16L39 16L39 15L40 15L40 17L41 17L41 15L42 15L42 17L44 17L44 19L42 19L42 21L44 21L44 22L45 22L45 21L44 21L44 19L47 19L47 13L49 13L49 14L50 14L50 15L48 15L48 16L49 16L49 19L48 19L48 21L51 21L51 22L53 22L53 19L52 19L52 21L51 21L51 20L49 20L49 19L50 19L50 15L51 15L51 14L50 14L50 13L49 13L49 12L48 12L48 11L47 11L47 9L48 9L48 8L47 8L47 7L46 7L46 6L45 6L45 7L46 7L46 8L45 8L45 9L44 9L44 10L45 10L45 12L47 12L47 13L46 13L46 15L44 15L44 14L45 14L45 13L44 13L44 11L43 11L43 12L42 12L42 8L43 8L43 7L44 7L44 5L47 5L47 3L44 3L44 4L43 4L43 3L42 3L42 2L41 2L41 1L40 1L40 3L41 3L41 4L43 4L43 5L42 5L42 6L41 6L41 5L40 5L40 6L39 6L39 7L38 7L38 6L37 6L37 10L35 10L35 8L34 8L34 6L33 6L33 9L32 9L32 8L31 8L31 9L32 9L32 10L31 10L31 11L30 11L30 10L29 10L29 11L26 11L26 8L24 8L24 9L25 9L25 10L23 10L23 11L26 11L26 16L25 16L25 15L23 15L23 16L22 16L22 17L21 17L21 18L20 18L20 17L17 17L17 16L19 16L19 15L20 15L20 16L21 16L21 15L22 15L22 14L23 14L23 13L24 13L24 12L22 12L22 11L21 11L21 10L20 10L20 8L22 8L22 9L23 9L23 7L24 7L24 3L23 3L23 2L22 2L22 1ZM32 1L32 2L33 2L33 1ZM46 1L46 2L47 2L47 1ZM22 3L22 5L23 5L23 3ZM31 4L31 5L32 5L32 4ZM8 5L8 7L9 7L9 5ZM25 5L25 7L26 7L26 5ZM27 5L27 8L30 8L30 5ZM22 6L22 7L23 7L23 6ZM28 6L28 7L29 7L29 6ZM31 6L31 7L32 7L32 6ZM35 6L35 7L36 7L36 6ZM40 6L40 7L41 7L41 8L42 8L42 7L43 7L43 6L42 6L42 7L41 7L41 6ZM39 8L39 9L38 9L38 10L39 10L39 11L40 11L40 8ZM51 8L51 9L50 9L50 10L51 10L51 9L52 9L52 8ZM27 9L27 10L28 10L28 9ZM33 9L33 11L31 11L31 12L30 12L30 11L29 11L29 12L30 12L30 13L29 13L29 19L30 19L30 23L32 23L32 25L29 25L29 26L28 26L28 25L27 25L27 26L25 26L25 25L23 25L23 26L25 26L25 28L24 28L24 29L23 29L23 28L22 28L22 27L21 27L21 25L22 25L22 23L23 23L23 24L24 24L24 22L25 22L25 24L26 24L26 21L27 21L27 20L26 20L26 19L28 19L28 18L27 18L27 17L28 17L28 13L27 13L27 17L26 17L26 18L25 18L25 17L23 17L23 18L21 18L21 19L22 19L22 20L18 20L18 19L17 19L17 18L16 18L16 19L17 19L17 22L16 22L16 23L15 23L15 21L13 21L13 20L10 20L10 22L11 22L11 21L12 21L12 24L10 24L10 26L13 26L13 27L11 27L11 28L10 28L10 30L11 30L11 31L13 31L13 29L15 29L15 30L14 30L14 31L15 31L15 33L14 33L14 34L15 34L15 35L13 35L13 36L17 36L17 37L13 37L13 40L14 40L14 38L15 38L15 39L16 39L16 38L17 38L17 39L18 39L18 38L17 38L17 37L19 37L19 39L20 39L20 38L22 38L22 39L21 39L21 41L20 41L20 42L21 42L21 43L19 43L19 42L18 42L18 41L19 41L19 40L17 40L17 42L16 42L16 41L15 41L15 43L16 43L16 44L17 44L17 45L18 45L18 47L19 47L19 45L20 45L20 47L21 47L21 46L22 46L22 48L21 48L21 49L22 49L22 48L23 48L23 47L24 47L24 48L26 48L26 47L29 47L29 46L32 46L32 45L33 45L33 47L32 47L32 50L33 50L33 49L36 49L36 50L37 50L37 46L35 46L35 47L34 47L34 43L36 43L36 44L35 44L35 45L37 45L37 43L38 43L38 47L40 47L40 48L41 48L41 47L43 47L43 48L44 48L44 49L45 49L45 48L47 48L47 47L46 47L46 45L47 45L47 44L50 44L50 45L51 45L51 43L50 43L50 42L49 42L49 39L50 39L50 38L49 38L49 37L48 37L48 38L47 38L47 39L43 39L43 40L42 40L42 41L41 41L41 42L42 42L42 44L43 44L43 40L44 40L44 42L45 42L45 44L44 44L44 45L40 45L40 44L39 44L39 43L40 43L40 41L38 41L38 39L39 39L39 37L38 37L38 38L37 38L37 35L34 35L34 33L36 33L36 34L37 34L37 31L36 31L36 32L34 32L34 29L33 29L33 28L32 28L32 27L31 27L31 26L32 26L32 25L33 25L33 27L35 27L35 29L38 29L38 28L36 28L36 25L37 25L37 27L39 27L39 29L40 29L40 28L41 28L41 25L40 25L40 23L39 23L39 24L38 24L38 23L37 23L37 21L38 21L38 22L39 22L39 21L40 21L40 20L39 20L39 21L38 21L38 20L37 20L37 19L36 19L36 17L37 17L37 15L39 15L39 12L38 12L38 11L37 11L37 12L36 12L36 11L35 11L35 12L34 12L34 13L33 13L33 11L34 11L34 9ZM52 10L52 11L51 11L51 12L52 12L52 11L54 11L54 10ZM20 11L20 12L19 12L19 13L20 13L20 14L21 14L21 13L20 13L20 12L21 12L21 11ZM6 12L6 13L5 13L5 14L6 14L6 15L3 15L3 14L2 14L2 15L3 15L3 16L6 16L6 17L7 17L7 18L9 18L9 17L8 17L8 16L6 16L6 15L7 15L7 14L6 14L6 13L7 13L7 12ZM37 12L37 13L36 13L36 15L37 15L37 14L38 14L38 12ZM41 12L41 14L42 14L42 15L43 15L43 16L44 16L44 17L45 17L45 18L46 18L46 16L44 16L44 15L43 15L43 13L42 13L42 12ZM13 13L13 14L14 14L14 13ZM31 13L31 15L30 15L30 17L31 17L31 18L32 18L32 19L31 19L31 21L32 21L32 22L33 22L33 25L34 25L34 26L35 26L35 25L36 25L36 22L35 22L35 20L34 20L34 19L33 19L33 17L32 17L32 16L33 16L33 15L32 15L32 13ZM34 13L34 15L35 15L35 13ZM52 14L52 15L53 15L53 14ZM52 16L52 18L53 18L53 16ZM11 17L11 18L12 18L12 17ZM34 17L34 18L35 18L35 17ZM19 18L19 19L20 19L20 18ZM23 18L23 19L24 19L24 20L22 20L22 22L21 22L21 21L19 21L19 23L20 23L20 22L21 22L21 23L22 23L22 22L23 22L23 21L24 21L24 20L25 20L25 19L24 19L24 18ZM54 18L54 21L55 21L55 18ZM32 19L32 21L33 21L33 22L34 22L34 25L35 25L35 22L34 22L34 20L33 20L33 19ZM27 22L27 23L28 23L28 22ZM49 22L49 26L50 26L50 24L51 24L51 23L50 23L50 22ZM41 23L41 24L42 24L42 23ZM13 24L13 25L14 25L14 24ZM19 24L19 25L16 25L16 27L15 27L15 26L14 26L14 28L16 28L16 32L18 32L18 30L17 30L17 29L18 29L18 28L19 28L19 30L20 30L20 29L21 29L21 31L20 31L20 32L21 32L21 33L25 33L25 32L26 32L26 33L28 33L28 34L27 34L27 35L26 35L26 36L24 36L24 35L25 35L25 34L23 34L23 36L22 36L22 38L23 38L23 39L24 39L24 38L23 38L23 36L24 36L24 37L27 37L27 36L29 36L29 37L28 37L28 38L27 38L27 40L28 40L28 39L31 39L31 38L32 38L32 40L29 40L29 41L28 41L28 42L27 42L27 43L28 43L28 44L26 44L26 43L25 43L25 42L24 42L24 41L26 41L26 40L24 40L24 41L23 41L23 40L22 40L22 41L21 41L21 42L22 42L22 41L23 41L23 43L24 43L24 45L23 45L23 44L22 44L22 43L21 43L21 44L20 44L20 45L22 45L22 46L24 46L24 45L25 45L25 44L26 44L26 45L28 45L28 46L29 46L29 45L28 45L28 44L29 44L29 43L31 43L31 44L30 44L30 45L32 45L32 44L33 44L33 43L34 43L34 42L35 42L35 41L34 41L34 40L37 40L37 39L35 39L35 37L36 37L36 36L35 36L35 37L34 37L34 35L33 35L33 37L34 37L34 40L33 40L33 38L32 38L32 37L31 37L31 36L32 36L32 35L31 35L31 33L32 33L32 34L33 34L33 33L32 33L32 32L33 32L33 30L32 30L32 28L31 28L31 30L32 30L32 31L31 31L31 32L30 32L30 34L29 34L29 33L28 33L28 32L26 32L26 29L25 29L25 30L23 30L23 29L21 29L21 27L19 27L19 25L21 25L21 24ZM52 24L52 25L51 25L51 26L52 26L52 25L53 25L53 24ZM39 25L39 27L40 27L40 25ZM17 26L17 27L18 27L18 26ZM5 27L5 30L8 30L8 27ZM27 27L27 30L30 30L30 27ZM49 27L49 30L52 30L52 27ZM6 28L6 29L7 29L7 28ZM28 28L28 29L29 29L29 28ZM50 28L50 29L51 29L51 28ZM11 29L11 30L12 30L12 29ZM21 31L21 32L25 32L25 31ZM51 31L51 32L52 32L52 31ZM53 31L53 32L55 32L55 31ZM16 33L16 35L19 35L19 34L20 34L20 33L19 33L19 34L18 34L18 33ZM55 34L55 35L56 35L56 34ZM4 35L4 36L5 36L5 35ZM20 35L20 36L19 36L19 37L20 37L20 36L21 36L21 35ZM6 36L6 37L7 37L7 38L6 38L6 39L7 39L7 38L8 38L8 39L9 39L9 41L10 41L10 43L9 43L9 44L11 44L11 45L10 45L10 46L11 46L11 45L12 45L12 43L11 43L11 41L12 41L12 40L10 40L10 37L9 37L9 36ZM29 37L29 38L31 38L31 37ZM2 38L2 39L3 39L3 38ZM48 38L48 39L47 39L47 41L46 41L46 40L45 40L45 41L46 41L46 44L47 44L47 42L48 42L48 39L49 39L49 38ZM6 40L6 41L7 41L7 40ZM32 40L32 41L30 41L30 42L32 42L32 41L33 41L33 42L34 42L34 41L33 41L33 40ZM36 41L36 43L37 43L37 42L38 42L38 41ZM52 41L52 42L53 42L53 41ZM6 42L6 43L7 43L7 44L8 44L8 42ZM17 42L17 43L18 43L18 42ZM28 42L28 43L29 43L29 42ZM18 44L18 45L19 45L19 44ZM52 44L52 45L54 45L54 44ZM7 45L7 46L8 46L8 45ZM39 45L39 46L40 46L40 47L41 47L41 46L40 46L40 45ZM44 45L44 46L45 46L45 45ZM1 46L1 47L2 47L2 46ZM35 47L35 48L36 48L36 47ZM8 48L8 49L9 49L9 48ZM27 49L27 52L30 52L30 49ZM49 49L49 52L52 52L52 49ZM16 50L16 51L15 51L15 53L16 53L16 52L17 52L17 50ZM28 50L28 51L29 51L29 50ZM50 50L50 51L51 51L51 50ZM12 51L12 53L13 53L13 51ZM22 51L22 54L23 54L23 53L24 53L24 52L23 52L23 51ZM25 51L25 53L26 53L26 51ZM32 51L32 53L33 53L33 54L34 54L34 51ZM36 51L36 52L35 52L35 53L37 53L37 52L38 52L38 51ZM42 51L42 53L44 53L44 51ZM46 52L46 53L47 53L47 52ZM18 53L18 54L19 54L19 55L17 55L17 56L19 56L19 55L20 55L20 54L21 54L21 53ZM27 53L27 54L28 54L28 53ZM29 53L29 54L30 54L30 53ZM55 53L55 54L57 54L57 53ZM51 54L51 55L50 55L50 56L51 56L51 55L52 55L52 54ZM26 56L26 57L27 57L27 56ZM56 56L56 57L57 57L57 56ZM0 0L0 7L7 7L7 0ZM1 1L1 6L6 6L6 1ZM2 2L2 5L5 5L5 2ZM50 0L50 7L57 7L57 0ZM51 1L51 6L56 6L56 1ZM52 2L52 5L55 5L55 2ZM0 50L0 57L7 57L7 50ZM1 51L1 56L6 56L6 51ZM2 52L2 55L5 55L5 52Z"
                                                                        fill="#000000" />
                                                                </g>
                                                            </g>
                                                        </svg>

                                                    </div>
                                                </div>
                                                <div class="text-center mt-2 mb-2">
                                                    <div style="font-size: 30px; color: green; font-weight: bold;">
                                                        Verification Successful </br>!</div>
                                                    <div style="font-size: 22px; color: green; font-weight: 350;">This
                                                        Vaccination Certificate is </br>Valid.</div>
                                                </div>
                                            </div>
                                            <div </div>
                                            </div>
                                            <div>
                                                <div class="row m-0">
                                                    <div class="col-md-5 col-print-sm p-0">
                                                        <div class="text-center p-2"
                                                            style="text-align: center; background-color: rgb(238, 238, 238); font-size: 14px; font-weight: bold; border: 1px solid rgb(222, 226, 230);">
                                                            Beneficiary Details (টিকা গ্রহণকারীর বিবরণ)
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Certificate No:<br />
                                                                    সার্টিফিকেট নং:
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ $information->certificate_no }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    @if($information->nid || !$information->birth_certificate)
                                                                        NID Number:<br />
                                                                        জাতীয় পরিচয়পত্র নং:
                                                                    @else
                                                                        Passport No:<br />
                                                                        পাসপোর্ট নং:
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                @if($information->nid || !$information->birth_certificate)
                                                                    <div class="cert-verify-content-div"
                                                                        style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                        {{ $information->nid  ? $information->nid :'N/A' }}
                                                                    </div>
                                                                 @else
                                                                  <div class="cert-verify-content-div"
                                                                        style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                        {{$information->passport ? $information->passport : 'N/A' }}
                                                                    </div>
                                                                 @endif
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    @if(!$information->nid && $information->birth_certificate)
                                                                        Birth Reg. Cert. No:<br/>
                                                                        জন্মনিবন্ধন সনদপত্র নম্বর:
                                                                    @else
                                                                        Passport No:<br/>
                                                                        পাসপোর্ট নং:
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;"> 
                                                                    <span>{{ (!$information->nid && $information->birth_certificate) ? $information->birth_certificate :($information->passport ? $information->passport : 'N/A') }}</span> 
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Country/Nationality:<br />
                                                                    দেশ/জাতীয়তা:
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ $information->nationality }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Name:<br />
                                                                    নাম:
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ $information->name }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Date of Birth:<br />
                                                                    জন্ম তারিখ:
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ $information->dob }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Gender:<br />
                                                                    লিঙ্গ:
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; text-transform: capitalize;">
                                                                    {{ $information->gender }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7 col-print-md p-0">
                                                        <div class="text-center p-2"
                                                            style="text-align: center; background-color: rgb(238, 238, 238); font-size: 14px; font-weight: bold; border: 1px solid rgb(222, 226, 230);">
                                                            Vaccination Details (টিকা প্রদানের বিবরণ)
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Date of Vaccination (Dose 1):<br />
                                                                    টিকা প্রদানের তারিখ (ডোজ ১):
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ $information->date_of_dose1 }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Name of Vaccine (Dose 1):<br />
                                                                    টিকার নাম (ডোজ ১):
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ get_dosename($information->name_of_dose1) }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Date of Vaccination (Dose 2):<br />
                                                                    টিকা প্রদানের তারিখ (ডোজ ২):
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ $information->date_of_dose2 }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Name of Vaccine (Dose 2):<br />
                                                                    টিকার নাম (ডোজ ২):
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ get_dosename($information->name_of_dose2) }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Vaccination Center:<br />
                                                                    টিকা প্রদানের কেন্দ্র:
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ $information->hospital_name }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Vaccinated By:<br />
                                                                    টিকা প্রদানকারী:
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    Directorate General of Health Services (DGHS)
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-6 col-p-50"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 4px; overflow-wrap: break-word;">
                                                                    Total Doses Given:<br />
                                                                    মোট ডোজ সংখ্যা:
                                                                </div>
                                                            </div>
                                                            <div class="col-6"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 4px; overflow-wrap: break-word;">
                                                                    {{ $information->total_dose }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if ($information->name_of_dose3 && $information->date_of_dose3)
                                                        <div class="text-center p-2"
                                                            style="text-align: center; background-color: rgb(238, 238, 238); font-size: 14px; font-weight: bold; border: 1px solid rgb(222, 226, 230);">
                                                            Other Doses (অন্যান্য ডোজসমূহ):</div>
                                                        <div class="row m-0">
                                                            <div class="col-4"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 5px; font-weight: bold;">
                                                                    Dose (ডোজ):</div>
                                                            </div>
                                                            <div class="col-4"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: center; padding: 5px; font-weight: bold;">
                                                                    Vaccine Name (টিকার নাম):</div>
                                                            </div>
                                                            <div class="col-4"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 5px; font-weight: bold;">
                                                                    Date (তারিখ):</div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-0">
                                                            <div class="col-4"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: right; padding: 5px; overflow-wrap: break-word; text-transform: capitalize;">
                                                                    dose-3</div>
                                                            </div>
                                                            <div class="col-4"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: center; padding: 5px; overflow-wrap: break-word;">
                                                                    {{ get_dosename($information->name_of_dose3) }}
                                                                </div>
                                                            </div>
                                                            <div class="col-4"
                                                                style="border: 1px dashed rgb(222, 226, 230);">
                                                                <div class="cert-verify-content-div"
                                                                    style="font-size: 13px; text-align: left; padding: 5px; overflow-wrap: break-word;">
                                                                    {{ $information->date_of_dose3 }}</div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="p-2"
                                                style="text-align: center; border: 1px solid rgb(222, 226, 230);">
                                                For any further assistance, please visit www.dghs.gov.bd or e-mail:
                                                info@dghs.gov.bd <br />
                                                (প্রয়োজনে www.dghs.gov.bd ওয়েব সাইটে ভিজিট করুন অথবা ইমেইল করুনঃ
                                                info@dghs.gov.bd)
                                            </div>
                                            <div class="text-center p-2"
                                                style="text-align: center; background-color: rgb(238, 238, 238); font-size: 14px; font-weight: bold; border: 1px solid rgb(222, 226, 230);">
                                                In Cooperation With
                                            </div>
                                            <div class="text-center p-2 mb-3 footer-cert-verify-img"
                                                style="border: 1px solid rgb(222, 226, 230);">
                                                <img src="{{asset('assets/Credit_Logo.68be46aa.png')}}"
                                                    alt="ict logo" style="max-width: 80%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                    <footer class="su-main-footer-area no-print">
                        <div class="container mt-5">
                            <div class="row text-left">
                                <div class="col-12 col-md-2 su-footer-logo mb-3">
                                    <img src="https://surokkha-gov-bd.net/frontend/verification_new/assets/images/logo_white.c4093db4.svg"
                                        alt="Surokkha">
                                </div>
                                <div class="col-12 col-md-2">
                                    <ul class="list-footer text-small mb-5">
                                        <li><a class="footer-link" href="/faq"
                                                style="font-family: SolaimanLipi;">জিজ্ঞাসা</a></li>
                                        <li><a class="footer-link" href="/help"
                                                style="font-family: SolaimanLipi;">সহায়িকা</a></li>
                                        <li>
                                            <a class="footer-link" href="/privacy-policy"
                                                style="font-family: SolaimanLipi;">প্রাইভেসি পলিসি</a>
                                        </li>
                                        <li>
                                            <a class="footer-link" href="/terms-of-service"
                                                style="font-family: SolaimanLipi;">টার্মস অফ সার্ভিসেস</a>
                                        </li>
                                        <li>
                                            <a class="footer-link" href="/affiliates"
                                                style="font-family: SolaimanLipi;">অন্যান্য সহযোগী প্রতিষ্ঠানসমূহ</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-12 col-md-4 su-footer-l-col">
                                    <p style="font-family: SolaimanLipi;">কারিগরি সহায়তায় – তথ্য ও যোগাযোগ প্রযুক্তি
                                        অধিদপ্তর &nbsp;</p>
                                    <img alt="" class="img-fluid"
                                        src="https://surokkha-gov-bd.net/frontend/verification_new/assets/images/ict.52410752.png">
                                </div>
                                <div class="col-12 col-md-4 pt-5 pt-md-0 su-footer-r-col">
                                    <p style="font-family: SolaimanLipi;">সহযোগী সংস্থাসমূহ –&nbsp;</p>
                                    <img alt="" class="img-fluid"
                                        src="https://surokkha-gov-bd.net/frontend/verification_new/assets/images/org.ed08c793.png">
                                </div>
                            </div>
                        </div>
                    </footer>

                    <!-- Bootstrap bunlde js -->
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
                        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
                    </script>



                    <script>
                        document.body.classList.remove("no-js");
                    </script>
                    <script>
                        if (-1 !== navigator.userAgent.indexOf('MSIE') || -1 !== navigator.appVersion.indexOf('Trident/')) {
                            document.body.classList.add('is-IE');
                        }
                    </script>
                    <script src="https://surokkha-govbd.info/wp-content/plugins/bangla-font-solution/assets/js/plugin.js"
                        id="bangla-font-solution-js"></script>
                    <script id="twenty-twenty-one-ie11-polyfills-js-after">
                        (Element.prototype.matches && Element.prototype.closest && window.NodeList && NodeList.prototype.forEach) ||
                        document.write(
                            '<script src="https://surokkha-govbd.info/wp-content/themes/twentytwentyone/assets/js/polyfills.js"></scr' +
                            'ipt>');
                    </script>
                    <script src="https://surokkha-govbd.info/wp-content/themes/twentytwentyone/assets/js/responsive-embeds.js?ver=5.9.2"
                        id="twenty-twenty-one-responsive-embeds-script-js"></script>
                    <script>
                        /(trident|msie)/i.test(navigator.userAgent) && document.getElementById && window.addEventListener && window
                            .addEventListener("hashchange", (function() {
                                var t, e = location.hash.substring(1);
                                /^[A-z0-9_-]+$/.test(e) && (t = document.getElementById(e)) && (
                                    /^(?:a|select|input|button|textarea)$/i.test(t.tagName) || (t.tabIndex = -1), t.focus())
                            }), !1);
                    </script>


                </body>

                </html>
            </div>
        </main>



        <p></p>
    </div>

    <style id="skip-link-styles">
        .skip-link.screen-reader-text {
            border: 0;
            clip: rect(1px, 1px, 1px, 1px);
            clip-path: inset(50%);
            height: 1px;
            margin: -1px;
            overflow: hidden;
            padding: 0;
            position: absolute !important;
            width: 1px;
            word-wrap: normal !important;
        }

        .skip-link.screen-reader-text:focus {
            background-color: #eee;
            clip: auto !important;
            clip-path: none;
            color: #444;
            display: block;
            font-size: 1em;
            height: auto;
            left: 5px;
            line-height: normal;
            padding: 15px 23px 14px;
            text-decoration: none;
            top: 5px;
            width: auto;
            z-index: 100000;
        }
    </style>
    <script>
        (function() {
            var skipLinkTarget = document.querySelector('main'),
                sibling,
                skipLinkTargetID,
                skipLink;

            // Early exit if a skip-link target can't be located.
            if (!skipLinkTarget) {
                return;
            }

            // Get the site wrapper.
            // The skip-link will be injected in the beginning of it.
            sibling = document.querySelector('.wp-site-blocks');

            // Early exit if the root element was not found.
            if (!sibling) {
                return;
            }

            // Get the skip-link target's ID, and generate one if it doesn't exist.
            skipLinkTargetID = skipLinkTarget.id;
            if (!skipLinkTargetID) {
                skipLinkTargetID = 'wp--skip-link--target';
                skipLinkTarget.id = skipLinkTargetID;
            }

            // Create the skip link.
            skipLink = document.createElement('a');
            skipLink.classList.add('skip-link', 'screen-reader-text');
            skipLink.href = '#' + skipLinkTargetID;
            skipLink.innerHTML = 'Skip to content';

            // Inject the skip link.
            sibling.parentElement.insertBefore(skipLink, sibling);
        }());
    </script>
</body>

</html>
