# PetMeet

> Plataforma web que conecta ONGs de resgate de animais a pessoas interessadas em adotar

Projeto de Curricularização da Extensão — 4º semestre de Análise e Desenvolvimento de Sistemas (ADS)  
**Disciplina:** Eletiva I - Programação Web  
**Professor:** Me. Leonardo José de Lima Ferrucci  
**Instituição:** Fatec - Araraquara

---

## Integrantes do grupo

| Nome | GitHub |
|---|---|
| Artur Rabello | [Artur-Rabello](https://github.com/Artur-Rabello) |
| Luis Fernando | [luis-f-rios](https://github.com/luis-f-rios) |
| Miguel Angelo | [miguel336826](https://github.com/miguel336826) |
| Rafael Spaziani | [Rafaspaziani](https://github.com/Rafaspaziani) |

---

## Sobre o projeto

Muitas ONGs resgatam e cuidam de animais, mas têm dificuldade de divulgá-los para quem quer adotar.

O sistema conecta **ONGs** que resgatam e cuidam de animais a **pessoas** que querem adotar. As ONGs cadastram os animais disponíveis (com foto), e o público consegue visualizá-los na página inicial. Os usuários interessados também podem enviar pedidos de adoção e acompanhar suas solicitações.

---

## Funcionalidades

- Página inicial com a lista de animais cadastrados, exibindo foto, nome, espécie, raça, descrição, ONG responsável e situação (disponível ou reservado)
- Cadastro e login de usuários, com logout
- Cadastro de ONGs, feito pelo administrador
- Cadastro de animais com upload de imagem, feito pelas ONGs
- Solicitação de adoção, com envio de mensagem pelo usuário
- Página "Meus pedidos", para o usuário acompanhar suas solicitações e respectivos status
- Relatórios administrativos de animais, ONGs, usuários e pedidos de adoção
- Exclusão de animais e da imagem correspondente
- Exclusão de registros pelos relatórios administrativos
- Menu que muda conforme o nível do usuário logado
- Cabeçalho e rodapé idênticos em todas as páginas

---

## Níveis de acesso

| Nível | Perfil | O que pode fazer |
|---|---|---|
| 1 | Administrador | Cadastrar ONGs, visualizar os relatórios administrativos e excluir registros |
| 2 | ONG | Cadastrar animais para adoção |
| 3 | Usuário comum | Criar conta, entrar, visualizar os animais, solicitar adoção e acompanhar seus pedidos |

---

## Tecnologias utilizadas

- **PHP 8** (obrigatoriamente procedural, sem Programação Orientada a Objetos)
- **MySQL / MariaDB**
- **HTML5, CSS3 e Bootstrap 5.3** (via CDN)
- **Git e GitHub** para versionamento

---

## Segurança

- Senhas armazenadas com **hash SHA-256 e salt** (para usuários cadastrados, o salt é o SHA-256 do e-mail utilizado no login)
- **Prepared Statements** (`mysqli`) nas consultas ao banco
- Prevenção de **XSS** com `htmlspecialchars` nas saídas
- Validação de upload de imagem (verificação da imagem, formatos JPG, PNG ou WEBP, tamanho máximo de 2 MB e nome aleatório)
- Controle de acesso por nível, com verificação de sessão nas páginas restritas

---

## Estrutura de pastas

```text
.
├── auth/        # Verificação de sessão e nível de acesso
├── config/      # Conexão com o banco (conecta.php)
├── css/         # Estilos do projeto (css.css)
├── includes/    # Cabeçalho e rodapé reutilizados em todas as páginas
├── pages/       # Páginas do sistema (index.php é a página inicial)
├── sql/         # Scripts de criação do banco e dados de teste
├── submit/      # Consultas e processamento dos formulários
└── uploads/     # Imagens enviadas, armazenadas em uploads/animais/
```

---

## Banco de dados

Nome do banco: `db_adocao`

| Tabela | Descrição |
|---|---|
| `usuario` | Administrador, ONGs e usuários comuns, diferenciados pela coluna `nivel_usuario` |
| `animal` | Animais cadastrados pelas ONGs |
| `adocao` | Pedidos de adoção feitos pelos usuários |

**Diagrama do banco:** adicionar a imagem em `docs/diagrama.png` e referenciá-la abaixo.

![Diagrama do banco de dados](docs/diagrama.png)

---

## Instalação

### Requisitos

- [XAMPP](https://www.apachefriends.org/) (ou WAMP/Laragon), com **Apache**, **PHP 8+** e **MySQL/MariaDB**
- Navegador com acesso à internet (o Bootstrap e as fontes são carregados via CDN)

### Passo a passo

**1. Baixe o projeto**

```bash
git clone https://github.com/luis-f-rios/fatec-web-petmeet
```

Ou baixe o `.zip` e extraia.

**2. Coloque a pasta no servidor local**

Copie a pasta do projeto para dentro do diretório `htdocs` do XAMPP, por exemplo:  
`C:\xampp\htdocs\fatec-web-petmeet`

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

```text
http://localhost/fatec-web-petmeet/pages/index.php
```

---

## Primeiro acesso

Use a conta de administrador criada pelo script SQL:

| Campo | Valor |
|---|---|
| E-mail | `admin@email.com` |
| Senha | `Admin@123` |

**Como testar os três níveis de usuário:**

1. Entre como **administrador** e use **Cadastrar ONG** no menu para criar uma ONG. Os relatórios administrativos também ficam disponíveis no menu.
2. Saia e entre com a conta da **ONG** criada. Use **Cadastrar Animal** para adicionar um animal com foto.
3. Saia e clique em **Criar conta** para cadastrar um **usuário comum**. Ele poderá visualizar os animais, enviar um pedido de adoção e acompanhar a solicitação em **Meus pedidos**.

---

## Solução de problemas

| Problema | Possível causa e solução |
|---|---|
| Página em branco ou erro de conexão | MySQL desligado ou dados incorretos em `config/conecta.php` |
| Erro `Unknown database 'db_adocao'` | O script `sql/banco.sql` ainda não foi importado |
| Imagem não aparece ou upload falha | A pasta do projeto não tem permissão de escrita; confira `uploads/animais/` |
| Visual sem estilo | Sem internet: o Bootstrap e as fontes são carregados via CDN |

---

## Links do projeto

- **Repositório no GitHub:** [fatec-web-petmeet](https://github.com/luis-f-rios/fatec-web-petmeet)
- **Vídeo do sistema funcionando (YouTube):** [LINK DO VÍDEO]
- **Relatório:** [LINK OU CAMINHO DO ARQUIVO]
- **Manual de utilização:** [LINK OU CAMINHO DO ARQUIVO]

---

## Licença e uso

Projeto acadêmico, desenvolvido para fins educacionais.  
[Opcional: informe uma licença, por exemplo MIT.]

---

*Fatec - Araraquara — 2º Ano/4º Semestre*
