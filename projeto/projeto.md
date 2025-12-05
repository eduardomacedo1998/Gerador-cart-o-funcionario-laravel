1. Arquitetura e Fluxo
O fluxo será:

Cadastro: Admin cadastra o funcionário e faz upload da foto.

Processamento: O sistema gera um QR Code único (pode conter um VCard ou um link de validação).

Visualização: Uma view Blade (ou componente Vue) mostra o "preview" do crachá.

Exportação: O sistema converte esse HTML/CSS em um PDF pronto para impressão no tamanho padrão (CR80).

2. Ferramentas Essenciais (Libs)
Para não reinventar a roda, vamos usar dois pacotes consagrados no ecossistema Laravel:

QR Code: simplesoftwareio/simple-qrcode (Simples e flexível).  
Fallback: bacon/bacon-qr-code is supported as a fallback and will be used to generate scalable SVG QR codes when the simple-qrcode package (or ext-gd) is not available.

PDF: barryvdh/laravel-dompdf (Para gerar o PDF a partir de uma View Blade).

How to enable QR generation locally:

- Install the QR library (if not installed):

	composer require simplesoftwareio/simple-qrcode

- Make sure storage is linked so generated images are publicly accessible:

	php artisan storage:link

If you want to enable PDF export later (recommended):

	composer require barryvdh/laravel-dompdf

The application will attempt to generate a PNG QR code for each employee when created. If the package is not present the employee will still be created but the QR will not be generated until you install the package above.