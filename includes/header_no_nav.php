<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: 'hsl(40 33% 98%)',
                        foreground: 'hsl(220 15% 10%)',
                        primary: 'hsl(220 15% 10%)',
                        'primary-foreground': 'hsl(40 33% 98%)',
                        secondary: 'hsl(35 25% 90%)',
                        muted: 'hsl(35 20% 92%)',
                        'muted-foreground': 'hsl(220 10% 40%)',
                        accent: 'hsl(35 40% 85%)',
                        border: 'hsl(35 20% 88%)',
                        destructive: 'hsl(0 84% 60%)',
                        'destructive-foreground': 'hsl(0 0% 100%)',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Playfair Display"', 'serif'],
                    },
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body { @apply bg-background text-foreground; font-family: theme('fontFamily.sans'); }
            h1, h2, h3 { font-family: theme('fontFamily.display'); }
        }
        .glass { @apply bg-white/70 backdrop-blur-md border border-white/20 shadow-xl; }
    </style>
</head>
<body>
