# Zelo — sistema visual (inspirado no Stitch projeto 8105323422249720123, com identidade própria)

Conceito: chaveiro e etiqueta de chave. Cada imóvel é uma etiqueta de chave (furo, argola) sobre uma bancada fria; o mês é o quadro de chaves.
O Stitch sugeriu papel quente + mono; o Dia 20 já usa isso. O Zelo NÃO repete: base fria de concreto/cinza-esverdeado, latão como acento.

Cores (claro): fundo #EEF1EE (concreto), superfície #F8FAF8, hairline #D5DCD6, tinta #12201B (verde-quase-preto, texto e botão), texto secundário #4C5A54,
latão #A9791F (acento, argola da chave, foco decorativo), recebido #1F6B4A, aguardando #A9791F, atrasado #B23A2E, info #2C5E75.
Escuro: fundo #0F1A16, superfície #16241F, hairline #2A3B34, tinta clara #E8EFEA, latão #D4A743.
Tipografia: Bricolage Grotesque (títulos, nome do imóvel, 600, tracking -.02em) + Instrument Sans (UI) ; valores com tabular-nums na própria Instrument Sans (SEM monoespaçada; o Dia 20 usa mono).
Formas: etiqueta de chave com cantos 14px e chanfro no topo (clip-path), furo de 12px com argola SVG; botões 8px; inputs 8px.
Elevação: sem sombras pesadas; a etiqueta "levanta" 2px no hover com sombra 0 6px 14px rgba(18,32,27,.10).
Estados com carimbo redondo (círculo) ao lado do valor, não retangular: RECEBIDO (verde), AGUARDANDO (latão), ATRASADO (vermelho).
Layout: topo fixo fino com seletor de mês grande (Bricolage), quadro de etiquetas em grade responsiva (1/2/3/4 colunas), painel lateral direito "Recibo" com prévia do recibo A4 em tempo real.
Landing: o quadro de chaves como protagonista (parede de etiquetas que o visitante pode virar para "recebido"), sem esqueleto genérico.
Acessibilidade: AA, foco visível 2px tinta + 2px offset, alvos >=44px no toque, sem rolagem horizontal em 360px, prefers-reduced-motion.
Sem emojis, sem fotos de casa, sem 3D, sem azul corporativo, sem glow.
