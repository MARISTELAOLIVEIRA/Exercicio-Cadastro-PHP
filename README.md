# 📝 Sistema de Cadastro - Primeiro Projeto PHP

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

## 📚 Sobre o Projeto

Este é um projeto didático introdutório de PHP, desenvolvido para ensinar os **conceitos fundamentais** da linguagem e como ela interage com HTML através de formulários.

O sistema permite que o usuário preencha um formulário simples com seus dados pessoais e visualize essas informações processadas pelo servidor.

---

## 🎯 Objetivos de Aprendizagem

Ao completar este exercício, você será capaz de:

- ✅ Entender a estrutura básica de um projeto web com PHP
- ✅ Criar formulários HTML que enviam dados via método POST
- ✅ Receber e processar dados de formulários usando PHP
- ✅ Utilizar superglobais do PHP (`$_POST`)
- ✅ Aplicar boas práticas de segurança com `htmlspecialchars()`
- ✅ Integrar HTML, CSS, JavaScript e PHP em uma aplicação funcional

---

## 📂 Estrutura do Projeto

```
Cadastro/
│
├── index.html          # Página inicial do sistema
├── cadastro.html       # Página com o formulário de cadastro
├── processa.php        # Arquivo PHP que processa os dados
├── README.md           # Documentação do projeto
│
├── css/
│   └── style.css       # Estilos da aplicação
│
└── js/
    └── script.js       # Validação do formulário no lado do cliente
```

---

## 🔍 Como Funciona

### 1. **Página Inicial** (`index.html`)
- Apresenta o sistema ao usuário
- Contém um botão que redireciona para a página de cadastro

### 2. **Formulário de Cadastro** (`cadastro.html`)
- Apresenta um formulário com 3 campos:
  - **Nome** (texto)
  - **E-mail** (email)
  - **Idade** (número)
- O formulário usa o método **POST** para enviar dados
- Dados são enviados para `processa.php`

### 3. **Processamento PHP** (`processa.php`)
Este é o arquivo mais importante para o aprendizado de PHP!

```php
<?php
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$idade = $_POST['idade'] ?? '';
?>
```

**O que está acontecendo aqui?**

- **`$_POST`**: É uma superglobal do PHP que contém todos os dados enviados via método POST
- **`$_POST['nome']`**: Acessa o valor do campo com `name="nome"` do formulário
- **`??`**: Operador de coalescência nula - retorna uma string vazia se o valor não existir
- **`htmlspecialchars()`**: Converte caracteres especiais em HTML, prevenindo ataques XSS

---

## 🚀 Como Executar o Projeto

### Pré-requisitos

Você precisa ter um servidor PHP instalado. Opções:

1. **XAMPP** (Windows/Mac/Linux)
2. **MAMP** (Mac)
3. **WAMP** (Windows)
4. **PHP Built-in Server** (Nativo)

### Opção 1: Usando XAMPP/MAMP/WAMP

1. Copie a pasta `Cadastro` para o diretório do servidor:
   - XAMPP: `C:\xampp\htdocs\`
   - MAMP: `/Applications/MAMP/htdocs/`
   - WAMP: `C:\wamp64\www\`

2. Inicie o servidor Apache pelo painel de controle

3. Acesse no navegador:
   ```
   http://localhost/Cadastro/index.html
   ```

### Opção 2: Usando PHP Built-in Server (Recomendado para aprendizado!)

1. Abra o terminal na pasta do projeto

2. Execute o comando:
   ```bash
   php -S localhost:8000
   ```

3. Acesse no navegador:
   ```
   http://localhost:8000/index.html
   ```

---

## 🔐 Conceitos de Segurança

### Por que usar `htmlspecialchars()`?

Imagine que um usuário malicioso digite este nome:
```html
<script>alert('Hackeado!');</script>
```

**Sem proteção:**
```php
echo $nome; // Executa o código JavaScript!
```

**Com proteção:**
```php
echo htmlspecialchars($nome); // Exibe como texto, não executa!
```

O `htmlspecialchars()` converte:
- `<` → `&lt;`
- `>` → `&gt;`
- `"` → `&quot;`
- `'` → `&#039;`

Isso previne **ataques XSS (Cross-Site Scripting)** ✅

---

## 💡 Conceitos PHP Explicados

### 1. Superglobais
São arrays especiais do PHP sempre disponíveis em qualquer escopo:

- **`$_POST`**: Dados enviados via método POST
- **`$_GET`**: Dados enviados via URL (método GET)
- **`$_SERVER`**: Informações do servidor
- **`$_SESSION`**: Dados de sessão do usuário

### 2. Operador de Coalescência Nula (`??`)
```php
$nome = $_POST['nome'] ?? 'Valor padrão';
```
Se `$_POST['nome']` não existir, usa 'Valor padrão'

### 3. Interpolação de Variáveis
```php
echo "Olá, $nome!"; // Interpolação
echo 'Olá, $nome!'; // NÃO interpola (exibe literalmente)
```

---

## 🎨 Validação no Cliente vs Servidor

### JavaScript (Cliente)
```javascript
// Validação rápida, mas pode ser burlada
if (!nome || !email || !idade) {
  alert("Preencha todos os campos!");
}
```
⚠️ Usuários podem desabilitar JavaScript!

### PHP (Servidor)
```php
// Validação confiável, sempre executada
if (empty($nome) || empty($email) || empty($idade)) {
  die("Erro: campos obrigatórios!");
}
```
✅ Sempre use validação no servidor!

---

## 🏆 Desafios para Praticar

Tente implementar estas melhorias:

### Nível Básico ⭐
- [ ] Adicionar mais campos ao formulário (telefone, cidade)
- [ ] Criar uma validação de idade mínima (ex: 18 anos)
- [ ] Adicionar mensagens de erro personalizadas

### Nível Intermediário ⭐⭐
- [ ] Salvar os dados em um arquivo `.txt`
- [ ] Validar se o e-mail tem formato válido
- [ ] Criar um botão para limpar o formulário

### Nível Avançado ⭐⭐⭐
- [ ] Conectar com um banco de dados MySQL
- [ ] Criar uma página para listar todos os cadastros
- [ ] Implementar sistema de edição e exclusão

---

## 📖 Recursos para Estudo

- [Documentação Oficial do PHP](https://www.php.net/manual/pt_BR/)
- [W3Schools - PHP Tutorial](https://www.w3schools.com/php/)
- [PHP: The Right Way](https://phptherightway.com/)

---

## 🤝 Contribuindo

Este é um projeto didático! Sinta-se livre para:

- Reportar erros ou sugestões
- Propor melhorias no código
- Compartilhar suas implementações dos desafios

---

## 👨‍🏫 Notas do Professor

Este exercício foi projetado para ser o **primeiro contato** dos alunos com PHP. Os conceitos são apresentados de forma progressiva:

1. **Estrutura básica** - HTML e formulários
2. **Recebimento de dados** - Superglobal `$_POST`
3. **Segurança básica** - `htmlspecialchars()`
4. **Boas práticas** - Separação de responsabilidades

### Recomendações para o professor:

- Demonstre o funcionamento ao vivo antes de pedir aos alunos para replicar
- Peça aos alunos para modificarem o formulário e testarem
- Mostre o que acontece SEM o `htmlspecialchars()` (em ambiente controlado)
- Incentive a experimentação e os erros como parte do aprendizado

---

## 📝 Licença

Este projeto é de domínio público e pode ser usado livremente para fins educacionais.

---

**Desenvolvido para a disciplina de Web II - Senac** 🎓

Bons estudos! 💙
