# Olivas SaaS Hub

Tema WordPress **100% customizado** desenvolvido do zero para um marketplace de soluções SaaS, com foco em performance, código limpo e experiência de usuário premium.

Este projeto foi criado como parte do processo seletivo para a vaga de **Desenvolvedor Full-Stack WordPress (PJ)** na Olivas Digital.

## Sobre o Projeto

Olivas SaaS Hub é um marketplace curado de ferramentas SaaS, onde é possível cadastrar, listar e filtrar produtos com informações completas (logo, preço, screenshots, funcionalidades, etc.).

O tema foi desenvolvido **sem page builders** (zero Elementor, Divi, etc.), seguindo rigorosamente as exigências da vaga.

## Tecnologias Utilizadas

- **WordPress** (Custom Post Type + Taxonomias)
- **Advanced Custom Fields (ACF)** para gestão de campos personalizados
- **SASS/SCSS** com estrutura modular
- **Vite.js** para build e desenvolvimento moderno
- **PHP 8+** com código limpo e organizado
- **HTML5 semântico**
- **CSS Custom Properties**

## Estrutura do Tema
olivas-saas-hub/
├── assets/
│   ├── scss/                  # Estrutura modular SASS
│   │   ├── _variables.scss
│   │   ├── _mixins.scss
│   │   ├── _base.scss
│   │   ├── _layout.scss
│   │   ├── _components.scss
│   │   └── main.scss
│   └── js/
│       └── main.js
├── inc/
│   ├── cpt/
│   │   └── saas-product.php
│   └── acf/
│       └── fields-saas-product.php
├── template-parts/
│   └── components/
│       └── saas-card.php
├── archive-saas_product.php
├── single-saas_product.php
├── front-page.php
├── functions.php
├── style.css
├── vite.config.js
├── package.json
└── README.md
text## Como Rodar

1. **Clonar o repositório**

git clone https://github.com/mafforte/olivas-mafforte
cd olivas-saas-hub

Instalar dependências
npm install
Build dos assets
npm run build
Ativar o tema no WordPress

Copie a pasta olivas-saas-hub para /wp-content/themes/
Ative o tema no painel do WordPress (Aparência → Temas)
Ative o plugin Advanced Custom Fields


## Importar o Banco de Dados

No phpMyAdmin ou ferramenta equivalente, importe o arquivo database-olivas.sql disponível na raiz do projeto.
Após importar, acesse Configurações → Links Permanentes e clique em "Salvar alterações" para registrar as regras de URL.

## Funcionalidades Implementadas

Custom Post Type saas_product com archive em /saas/
Taxonomia saas_category
Campos ACF completos:
Logo
Screenshots (3 campos individuais)
Preço
Link para compra
Descrição curta
Principais funcionalidades (textarea)
Marcar como destaque

Filtro por categoria e faixa de preço na listagem
Tema Light/Dark
Componentização
Build moderno com Vite + SASS
Responsividade otimizada

## Como Cadastrar um Novo SaaS

Vá em SaaS Products → Adicionar Novo
Preencha:
Título (nome do SaaS)
Logo
Screenshots (1 a 3)
Preço (ex: R$ 89/mês)
Link para compra
Descrição curta
Principais funcionalidades (uma por linha)
Marque "Em Destaque" quando desejado

Atribua uma Categoria

## Requisitos da Vaga Atendidos

Desenvolvimento 100% customizado (zero page builders)
Uso de SASS + Vite.js
Custom Post Type + Taxonomias
Gestão avançada com ACF
HTML5 semântico
Performance e responsividade
Código organizado e documentado
Tema próprio do zero

## Banco de Dados
O arquivo database-olivas.sql está incluído na raiz do projeto para facilitar a importação e avaliação.
Após importar o banco, não esqueça de salvar as configurações de Links Permanentes.

## Contato
Desenvolvido por Raphael Mafforte Diniz como parte do processo seletivo para Desenvolvedor Full-Stack WordPress na Olivas Digital.
