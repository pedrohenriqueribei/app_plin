<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_Yeled.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_Yeled.png') }}">
    <title>@yield('titulo', 'Yeled - A Plataforma Infantil da Sua Igreja')</title>
    
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              'brand-blue': '#6366f1',
              'brand-orange': '#f59e0b',
              'brand-green': '#10b981',
              'brand-pink': '#ec4899',
            }
          }
        }
      }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased overflow-x-hidden">

    <!-- Navbar Baseada no _components.topo que você enviou antes -->
    <nav x-data="{ mobileMenuOpen: false, scrolled: false }"
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="scrolled ? 'pt-4 pb-4' : 'pt-6 pb-6'"
         class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 ease-out">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div :class="scrolled ? 'border border-slate-200 shadow-sm bg-white/90 backdrop-blur-md' : 'border-t border-transparent bg-transparent'"
                 class="flex items-center justify-between rounded-full px-4 py-3 sm:px-6 transition-all duration-300 ease-out">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-2">
                    <a href="/" class="flex items-center gap-2">
                        <div class="relative w-32 h-10">
                            <img src="{{ asset('images/logo_Yeled.png') }}" class="h-16" alt="Yeled" >
                        </div>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#funcionalidades" class="text-slate-600 hover:text-brand-blue font-semibold text-sm transition-colors">Funcionalidades</a>
                    <a href="#planos" class="text-slate-600 hover:text-brand-blue font-semibold text-sm transition-colors">Planos</a>
                </div>

                <!-- CTA -->
                <div class="hidden md:flex">
                    <a href="#contato" class="bg-brand-blue hover:bg-opacity-90 transition-all duration-300 text-white font-bold py-2.5 px-6 text-sm rounded-lg shadow-sm">
                        Agendar Apresentação
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-600 hover:text-brand-blue p-2">
                        <i data-lucide="menu" x-show="!mobileMenuOpen"></i>
                        <i data-lucide="x" x-show="mobileMenuOpen" style="display: none;"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" 
                 style="display: none;"
                 class="md:hidden mt-2 bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
                <div class="px-4 pt-4 pb-6 space-y-2 flex flex-col">
                    <a href="#funcionalidades" @click="mobileMenuOpen = false" class="text-slate-600 hover:text-brand-blue hover:bg-slate-50 px-4 py-3 rounded-xl transition-colors font-medium">Funcionalidades</a>
                    <a href="#planos" @click="mobileMenuOpen = false" class="text-slate-600 hover:text-brand-blue hover:bg-slate-50 px-4 py-3 rounded-xl transition-colors font-medium">Planos</a>
                    <a href="#contato" @click="mobileMenuOpen = false" class="mt-4 mx-4 text-center bg-brand-blue text-white font-bold py-3 px-6 rounded-lg shadow-sm">
                        Agendar Apresentação
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-20">
        @yield('conteudo')

        <!-- Conteúdo Padrão da Landing Page -->
        <!-- Hero Section -->
        <section class="relative pt-20 pb-24 overflow-hidden bg-transparent">
            <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
                <h1 class="text-[40px] sm:text-[56px] font-[800] tracking-[-0.03em] text-slate-900 leading-[1.1] mb-6 max-w-4xl mx-auto">
                    O departamento infantil que sua igreja <span class="text-brand-orange">sempre sonhou</span>
                </h1>
                <p class="text-slate-600 text-lg sm:text-xl font-medium mb-10 max-w-2xl mx-auto">
                    Gestão de check-in, segurança das crianças, comunicação com os pais e escalas de professores em uma única plataforma.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="#contato" class="w-full sm:w-auto bg-brand-blue hover:bg-brand-blue/90 text-white font-[700] py-4 px-8 rounded-lg shadow-md transition-colors">
                        Comece Agora
                    </a>
                    <a href="#funcionalidades" class="w-full sm:w-auto bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-[700] py-4 px-8 rounded-lg shadow-sm transition-colors">
                        Ver Funcionalidades
                    </a>
                </div>
                
                <div class="mt-16 max-w-5xl mx-auto bg-white p-4 rounded-3xl border border-slate-200 shadow-xl overflow-hidden aspect-video relative">
                    <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?q=80&w=1200&auto=format&fit=crop" class="w-full h-full object-cover rounded-2xl" alt="Preview da Plataforma" referrerpolicy="no-referrer">
                </div>
            </div>
        </section>

        <!-- Funcionalidades -->
        <section id="funcionalidades" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-[32px] sm:text-[40px] font-[800] tracking-[-0.02em] text-slate-900 leading-tight mb-4">
                        Uma plataforma feita para igrejas que levam o Ministério Infantil a sério
                    </h2>
                    <p class="text-lg text-slate-600">Tudo que sua equipe precisa para focar no que realmente importa: ensinar as crianças.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 shadow-sm flex flex-col">
                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center mb-4 shadow-sm text-brand-blue">
                            <i data-lucide="shield-check"></i>
                        </div>
                        <h3 class="font-[700] text-lg text-slate-900 mb-2">Check-in Seguro</h3>
                        <p class="text-slate-600">Geração de etiquetas térmicas e código de segurança para liberação dos pequenos.</p>
                    </div>
                    
                     <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 shadow-sm flex flex-col">
                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center mb-4 shadow-sm text-brand-orange">
                            <i data-lucide="users"></i>
                        </div>
                        <h3 class="font-[700] text-lg text-slate-900 mb-2">Escalas Automáticas</h3>
                        <p class="text-slate-600">Monte escalas rapidamente, com lembretes automáticos e gestão de ausências.</p>
                    </div>
                    
                     <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 shadow-sm flex flex-col">
                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center mb-4 shadow-sm text-brand-green">
                            <i data-lucide="calendar"></i>
                        </div>
                        <h3 class="font-[700] text-lg text-slate-900 mb-2">Gestão de Eventos</h3>
                        <p class="text-slate-600">Acompanhamento e inscrições para acampamentos, EBFs e programações anuais.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Planos de Assinatura -->
        <section id="planos" class="py-24 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4">
                 <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-[32px] sm:text-[40px] font-[800] tracking-[-0.02em] text-slate-900 leading-tight mb-4">
                        Planos para igrejas de todos os tamanhos
                    </h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                    <!-- Gratuito -->
                    <div class="rounded-[24px] p-8 border border-slate-200 bg-white shadow-sm flex flex-col">
                        <h3 class="text-[12px] uppercase tracking-[1px] text-slate-500 font-bold mb-2">Plano Gratuito</h3>
                        <div class="mb-6"><span class="text-[36px] font-[800] text-slate-900">R$ 0</span><span class="text-sm text-slate-500 font-[400]">/mês</span></div>
                        <ul class="space-y-4 mb-8 flex-1 text-sm text-slate-700">
                            <li class="flex gap-2 items-center"><i data-lucide="check" class="text-brand-blue w-4 h-4"></i> Até 30 check-ins/dia</li>
                            <li class="flex gap-2 items-center"><i data-lucide="check" class="text-brand-blue w-4 h-4"></i> Gestão básica para igrejas pequenas</li>
                        </ul>
                        <a href="#contato" class="block w-full py-3 text-center rounded-lg border border-slate-300 font-bold text-slate-700 hover:bg-slate-50 transition-colors">Testar Grátis</a>
                    </div>
                    
                    <!-- Congregação -->
                    <div class="rounded-[24px] p-8 bg-gradient-to-br from-slate-900 to-slate-800 text-white shadow-xl flex flex-col relative transform md:-translate-y-4 border border-slate-700">
                        <div class="absolute top-4 right-4 bg-brand-orange text-black text-[10px] font-[800] px-3 py-1 rounded-full uppercase">Mais Escolhido</div>
                        <h3 class="text-[12px] uppercase tracking-[1px] text-white/70 font-bold mb-2">Plano Congregação</h3>
                        <div class="mb-6"><span class="text-[36px] font-[800]">R$ 77,90</span><span class="text-sm text-white/70 font-[400]">/mês</span></div>
                        <ul class="space-y-4 mb-8 flex-1 text-sm text-white/90">
                            <li class="flex gap-2 items-center"><i data-lucide="check" class="text-brand-orange w-4 h-4"></i> Check-ins ilimitados na congregação</li>
                            <li class="flex gap-2 items-center"><i data-lucide="check" class="text-brand-orange w-4 h-4"></i> Escalas e controle completos</li>
                            <li class="flex gap-2 items-center"><i data-lucide="check" class="text-brand-orange w-4 h-4"></i> App dos professores e liderança</li>
                        </ul>
                        <a href="#contato" class="block w-full py-3 text-center rounded-lg bg-brand-blue text-white font-bold hover:bg-brand-blue/90 transition-colors">Assinar Agora</a>
                    </div>
                    
                    <!-- Eclésia -->
                    <div class="rounded-[24px] p-8 border border-slate-200 bg-white shadow-sm flex flex-col">
                        <h3 class="text-[12px] uppercase tracking-[1px] text-slate-500 font-bold mb-2">Plano Eclésia</h3>
                        <div class="mb-6"><span class="text-[28px] font-[800] text-slate-900">Personalizado</span></div>
                        <ul class="space-y-4 mb-8 flex-1 text-sm text-slate-700">
                            <li class="flex gap-2 items-center"><i data-lucide="check" class="text-brand-blue w-4 h-4"></i> Gestão multiunidades / denominações</li>
                            <li class="flex gap-2 items-center"><i data-lucide="check" class="text-brand-blue w-4 h-4"></i> Painel da sede centralizado</li>
                            <li class="flex gap-2 items-center"><i data-lucide="check" class="text-brand-blue w-4 h-4"></i> Treinamento customizado</li>
                        </ul>
                        <a href="#contato" class="block w-full py-3 text-center rounded-lg border border-slate-300 font-bold text-slate-700 hover:bg-slate-50 transition-colors">Falar com Consultor</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Formulário de Contato -->
        <section id="contato" class="py-24 bg-white relative">
            <div class="max-w-7xl mx-auto px-4">
                <div class="bg-slate-900 rounded-[32px] overflow-hidden shadow-2xl relative">
                    <div class="grid lg:grid-cols-2 gap-0">
                        <div class="p-10 md:p-16 flex flex-col justify-center">
                            <h2 class="text-[32px] sm:text-[40px] font-[800] tracking-[-0.02em] text-white leading-tight mb-6">
                                Pronto para revolucionar seu ministério infantil?
                            </h2>
                            <p class="text-slate-300 text-lg mb-8">
                                Agende uma demonstração e veja na prática como o Yeled substitui o papel e as múltiplas planilhas.
                            </p>
                            <ul class="space-y-4">
                                <li class="flex items-center gap-3 text-slate-300"><i data-lucide="check-circle-2" class="text-brand-blue"></i> Chamada de 15 minutos</li>
                                <li class="flex items-center gap-3 text-slate-300"><i data-lucide="check-circle-2" class="text-brand-blue"></i> Análise de cenários da sua igreja</li>
                                <li class="flex items-center gap-3 text-slate-300"><i data-lucide="check-circle-2" class="text-brand-blue"></i> Integração e acompanhamento</li>
                            </ul>
                        </div>
                        
                        <div class="bg-white m-4 sm:m-8 lg:my-8 lg:mr-8 rounded-[24px] p-8 shadow-xl">
                            <h3 class="text-xl font-[800] text-slate-900 mb-2 text-center">Agendar Apresentação</h3>
                            <form class="space-y-4 mt-6">
                                <div>
                                    <label class="block text-[12px] font-[600] text-slate-600 mb-1.5">Nome Completo</label>
                                    <input type="text" class="w-full px-3 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-brand-blue outline-none transition-all text-sm" placeholder="João Silva">
                                </div>
                                <div>
                                    <label class="block text-[12px] font-[600] text-slate-600 mb-1.5">E-mail</label>
                                    <input type="email" class="w-full px-3 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-brand-blue outline-none transition-all text-sm" placeholder="seu@email.com">
                                </div>
                                <div>
                                    <label class="block text-[12px] font-[600] text-slate-600 mb-1.5">Nome da Igreja</label>
                                    <input type="text" class="w-full px-3 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-brand-blue outline-none transition-all text-sm" placeholder="Primeira Igreja...">
                                </div>
                                <button type="button" class="w-full mt-4 bg-brand-blue hover:bg-brand-blue/90 text-white font-[700] text-[16px] py-3.5 px-6 rounded-lg transition-colors">
                                    Enviar Solicitação
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-2">
                    <a href="/" class="inline-block mb-6 bg-white p-2 rounded-xl">
                        <div class="relative w-32 h-10 flex">
                            <img src="{{ asset('images/logo_Yeled.png') }}" alt="Logo Yeled" class="object-contain object-left h-16">
                        </div>
                    </a>
                    <p class="text-slate-400 max-w-md text-sm leading-relaxed">
                        Mais segurança, organização e cuidado para o departamento infantil da sua igreja. O software mais completo com foco em excelência e acolhimento.
                    </p>
                </div>
                <div>
                    <h4 class="font-[800] text-white mb-6 text-sm uppercase tracking-wider">Acesso Rápido</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="#funcionalidades" class="text-slate-400 hover:text-white transition-colors">Funcionalidades</a></li>
                        <li><a href="#planos" class="text-slate-400 hover:text-white transition-colors">Nossos Planos</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-[800] text-white mb-6 text-sm uppercase tracking-wider">Contato</h4>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li>Fale pelo WhatsApp:<br/><span class="text-white">+55 (61) 99156-6128</span></li>
                        <li class="mt-4"><a href="#contato" class="text-brand-blue hover:text-white transition-colors border-b border-brand-blue">Agendar Demonstração</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 border-t border-slate-800 text-center text-xs text-slate-500 font-medium">
                © {{ date('Y') }} Yeled. Todos os direitos reservados.
            </div>
        </div>
    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
      lucide.createIcons();
    </script>
</body>
</html>
