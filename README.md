# Sistema de Cadastro - Lojas Brincos e Companhia

Este é um sistema simples de cadastro de novos colaboradores para as Lojas Brincos e Companhia, realizando uma interação entre **HTML**, **CSS** e **PHP**.

## 🚀 Tecnologias Utilizadas
- **HTML5:** Estruturação do formulário de captura de dados.
- **CSS3:** Estilização customizada para uma interface limpa e responsiva (sem dependência de frameworks externos).
- **PHP:** Processamento back-end, recebendo os dados do formulário via método `POST` e gerando uma página dinâmica de confirmação.

## 📁 Estrutura de Arquivos
O projeto é composto por três arquivos principais:
1. `cadastro.html`: Página inicial contendo o formulário de cadastro (Nome, Idade, Profissão, Salário, Experiência).
2. `style.css`: Arquivo de folhas de estilo contendo todas as regras visuais da aplicação.
3. `processaCadastro.php`: Script PHP responsável por receber os dados do formulário, armazená-los em variáveis e exibi-los em uma interface formatada com uma mensagem personalizada.

## 🛠️ Como Executar o Projeto
Como o projeto utiliza PHP para o processamento no back-end, os arquivos não funcionarão corretamente se abertos diretamente (duplo clique no arquivo). Eles precisam rodar em um servidor web.

**Usando XAMPP ou WAMP**
1. Instale um servidor local, como [XAMPP](https://www.apachefriends.org/).
2. Coloque a pasta do seu projeto dentro do diretório raiz do seu servidor (ex: pasta `htdocs` no XAMPP).
3. Inicie o serviço "Apache" no painel de controle do XAMPP.
4. Abra o seu navegador e acesse: `http://localhost/nome-da-sua-pasta/cadastro.html`.