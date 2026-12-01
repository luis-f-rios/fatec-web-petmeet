# [NOME DO PROJETO]

> [Frase curta que resume o projeto. Ex.: Plataforma web que conecta ONGs de resgate de animais a pessoas interessadas em adotar.]

Projeto de Curricularização da Extensão — 4º semestre de Análise e Desenvolvimento de Sistemas (ADS)
**Disciplinas:** Programação Web (PHP) e Banco de Dados (MySQL)
**Professor:** Me. Leonardo José de Lima Ferrucci
**Instituição:** [NOME DA FACULDADE / UNIDADE]

---

## Integrantes do grupo

| Nome | GitHub |
|---|---|
| [Nome do integrante 1] | [@usuario](https://github.com/usuario) |
| [Nome do integrante 2] | [@usuario](https://github.com/usuario) |
| [Nome do integrante 3] | [@usuario](https://github.com/usuario) |
| [Nome do integrante 4] | [@usuario](https://github.com/usuario) |

---

## Sobre o projeto

[Descreva em 3 a 5 linhas: qual problema o sistema resolve, para quem ele foi feito e qual a ligação com a extensão universitária.]

O sistema conecta **ONGs** que resgatam e cuidam de animais a **pessoas** que querem adotar. As ONGs cadastram os animais disponíveis (com foto) e o público consegue visualizá-los na página inicial.

---

## Funcionalidades

- Página inicial com a lista de animais disponíveis para adoção
- Cadastro e login de usuários, com logout
- Cadastro de ONGs, feito pelo administrador
- Cadastro de animais com upload de imagem, feito pelas ONGs
- Exclusão de animais (e da imagem correspondente), feita pelo administrador
- Menu que muda conforme o nível do usuário logado
- Cabeçalho e rodapé idênticos em todas as páginas

---

## Níveis de acesso

| Nível | Perfil | O que pode fazer |
|---|---|---|
| 1 | Administrador | Cadastrar ONGs e remover animais |
| 2 | ONG | Cadastrar animais |
| 3 | Usuário comum | Criar conta, entrar e visualizar os animais |

---

## Tecnologias utilizadas

- **PHP** (obrigatoriamente procedural, sem Programação Orientada a Objetos)
- **MySQL / MariaDB**
- **HTML5, CSS3 e Bootstrap 5.3** (via CDN)
- **Git e GitHub** para versionamento

---

## Segurança

- Senhas armazenadas com **hash SHA-256 e salt** (salt = SHA-256 do login)
- **Prepared Statements** (`mysqli`) nas consultas ao banco
- Prevenção de **XSS** com `htmlspecialchars` nas saídas
- Validação de upload de imagem (tipo real do arquivo, tamanho máximo de 2 MB e nome aleatório)
- Controle de acesso por nível, com verificação de sessão em cada página restrita

---

## Estrutura de pastas

```
.
├── auth/        # Verificação de sessão e nível de acesso
├── config/      # Conexão com o banco (conecta.php)
├── css/         # Estilos do projeto (css.css)
├── includes/    # Cabeçalho e rodapé reutilizados em todas as páginas
├── pages/       # Páginas do sistema (index.php é a página inicial)
├── sql/         # Script de criação do banco (banco.sql)
├── submit/      # Processamento dos formulários (cadastro, login, exclusão...)
└── uploads/     # Imagens enviadas (criada automaticamente no 1º upload)
```

---

## Banco de dados

Nome do banco: `db_adocao`

| Tabela    | Descrição                                                                         |
| --------- | --------------------------------------------------------------------------------- |
| `usuario` | Administrador, ONGs e usuários comuns (diferenciados pela coluna `nivel_usuario`) |
| `animal`  | Animais cadastrados pelas ONGs                                                    |
| `adocao`  | Pedidos de adoção feitos pelos usuários                                           |

**Diagrama do banco:** [inserir imagem em `docs/diagrama.png` e referenciar aqui]

```
![Diagrama do banco de dados](docs/diagrama.png)
```

---

## Instalação

### Requisitos

- [XAMPP](https://www.apachefriends.org/) (ou WAMP/Laragon), com **Apache**, **PHP 8+** e **MySQL/MariaDB**
- Navegador com acesso à internet (o Bootstrap e as fontes são carregados via CDN)

### Passo a passo

**1. Baixe o projeto**

```bash
git clone [LINK DO REPOSITÓRIO NO GITHUB]
```

Ou baixe o `.zip` e extraia.

**2. Coloque a pasta no servidor local**

Copie a pasta do projeto para dentro do diretório `htdocs` do XAMPP, por exemplo:
`C:\xampp\htdocs\[NOME-DA-PASTA]`

**3. Inicie os serviços**

No painel do XAMPP, clique em **Start** em **Apache** e **MySQL**.

**4. Crie o banco de dados**

1. Acesse `http://localhost/phpmyadmin`
2. Abra a aba **Importar**
3. Selecione o arquivo `sql/banco.sql` e clique em **Importar**

> O script recria o banco `db_adocao` do zero (`DROP DATABASE IF EXISTS`), cria as tabelas e já insere o administrador inicial. Se rodar de novo, todos os dados serão apagados.

**5. Confira a conexão**

Abra `config/conecta.php` e ajuste se o seu MySQL for diferente do padrão do XAMPP:

```php
$comp  = "localhost";
$user  = "root";
$senha = "";
$db    = "db_adocao";
```

**6. Acesse o sistema**

```
http://localhost/[NOME-DA-PASTA]/pages/index.php
```

---

## Primeiro acesso

Use a conta de administrador criada pelo script SQL:

| Campo | Valor |
|---|---|
| E-mail | `admin@email.com` |
| Senha | `Admin@123` |

**Como testar os três níveis de usuário:**

1. Entre como **administrador** e use **Cadastrar ONG** no menu para criar uma ONG.
2. Saia e entre com a conta da **ONG** criada. Use **Cadastrar Animal** para adicionar um animal com foto.
3. Saia e clique em **Criar conta** para cadastrar um **usuário comum**. Ele verá os animais na página inicial.

---

## Solução de problemas

| Problema | Possível causa e solução |
|---|---|
| Página em branco ou erro de conexão | MySQL desligado ou dados incorretos em `config/conecta.php` |
| Erro `Unknown database 'db_adocao'` | O script `sql/banco.sql` ainda não foi importado |
| Imagem não aparece ou upload falha | A pasta do projeto não tem permissão de escrita (a pasta `uploads/animais/` é criada automaticamente) |
| Visual sem estilo | Sem internet: o Bootstrap é carregado via CDN |

---

## Links do projeto

- **Repositório no GitHub:** [LINK DO REPOSITÓRIO]
- **Vídeo do sistema funcionando (YouTube):** [LINK DO VÍDEO]
- **Relatório:** [LINK OU CAMINHO DO ARQUIVO]
- **Manual de utilização:** [LINK OU CAMINHO DO ARQUIVO]

---

## Licença e uso

Projeto acadêmico, desenvolvido para fins educacionais.
[Opcional: informe uma licença, por exemplo MIT.]

---

*[NOME DA FACULDADE] — [ANO/SEMESTRE]*
