/*
    DADOS DE TESTE

    Login de TODAS as contas de teste (ONGs e usuarios): senha  Senha@123
    O login e o e-mail de cada conta. Todos os nomes, e-mails e telefones sao ficticios.
*/

USE db_adocao;

/* ---------------------------------------------------------------
   ONGs (nivel 2)
   --------------------------------------------------------------- */
INSERT INTO usuario(id_usuario, nome_usuario, senha_usuario, salt_usuario, email_usuario, telefone_usuario, endereco_usuario, nivel_usuario) VALUES
(2, 'Patas do Bem',            '', '', 'contato@patasdobem.exemplo.com',     '(16) 99999-0002', 'Rua das Acácias, 120 - Vila Xavier, Araraquara/SP',   2),
(3, 'Amigos de Quatro Patas',  '', '', 'contato@amigos4patas.exemplo.com',   '(16) 99999-0003', 'Av. dos Ipês, 450 - Centro, Araraquara/SP',           2),
(4, 'Lar dos Bichinhos',       '', '', 'contato@lardosbichinhos.exemplo.com','(16) 99999-0004', 'Rua Jasmim, 87 - Jardim Primavera, Araraquara/SP',    2),
(5, 'Focinho Feliz',           '', '', 'contato@focinhofeliz.exemplo.com',   '(16) 99999-0005', 'Rua dos Girassóis, 305 - Vila Harmonia, Araraquara/SP', 2),
(6, 'Cantinho Animal',         '', '', 'contato@cantinhoanimal.exemplo.com', '(16) 99999-0006', 'Rua das Palmeiras, 60 - Santana, Araraquara/SP',      2);

/* ---------------------------------------------------------------
   Usuarios (nivel 3)
   --------------------------------------------------------------- */
INSERT INTO usuario(id_usuario, nome_usuario, senha_usuario, salt_usuario, email_usuario, telefone_usuario, endereco_usuario, nivel_usuario) VALUES
(7,  'Ana Beatriz Souza',      '', '', 'ana.souza@exemplo.com',      '(16) 98888-0007', NULL, 3),
(8,  'Bruno Henrique Lima',    '', '', 'bruno.lima@exemplo.com',     '(16) 98888-0008', NULL, 3),
(9,  'Carla Mendes Oliveira',  '', '', 'carla.oliveira@exemplo.com', '(16) 98888-0009', NULL, 3),
(10, 'Diego Ferreira Santos',  '', '', 'diego.santos@exemplo.com',   '(16) 98888-0010', NULL, 3),
(11, 'Eduarda Costa Almeida',  '', '', 'eduarda.almeida@exemplo.com','(16) 98888-0011', NULL, 3),
(12, 'Felipe Rocha Martins',   '', '', 'felipe.martins@exemplo.com', '(16) 98888-0012', NULL, 3),
(13, 'Gabriela Nunes Pereira', '', '', 'gabriela.pereira@exemplo.com','(16) 98888-0013', NULL, 3),
(14, 'Henrique Barbosa Dias',  '', '', 'henrique.dias@exemplo.com',  '(16) 98888-0014', NULL, 3),
(15, 'Isabela Carvalho Ramos', '', '', 'isabela.ramos@exemplo.com',  '(16) 98888-0015', NULL, 3),
(16, 'João Pedro Teixeira',    '', '', 'joao.teixeira@exemplo.com',  '(16) 98888-0016', NULL, 3);

/* Mesmo esquema do sistema: salt = SHA-256(login/e-mail) e senha = SHA-256(senha + salt). Nao altera o admin (id 1). */
UPDATE usuario
SET salt_usuario  = SHA2(email_usuario, 256),
    senha_usuario = SHA2(CONCAT('Senha@123', SHA2(email_usuario, 256)), 256)
WHERE id_usuario > 1;

/* ---------------------------------------------------------------
   Animais (12)
   ONG 2 (Patas do Bem): 5 | ONG 3 (Amigos de Quatro Patas): 3
   ONG 4 (Lar dos Bichinhos): 3 | ONG 5 (Focinho Feliz): 1 | ONG 6 (Cantinho Animal): 0
   Animais com pedido pendente ou aprovado ficam como 'reservado', como o sistema faz.
   --------------------------------------------------------------- */
INSERT INTO animal(id_animal, nome_animal, especie_animal, raca_animal, sexo_animal, porte_animal, idade_animal, descricao_animal, status_animal, imagem_animal, id_usuario) VALUES
(1,  'Thor',    'Cachorro', 'SRD (vira-lata)', 'Macho', 'Grande',  3, 'Brincalhão e muito carinhoso. Convive bem com crianças e adora passear.',                 'reservado',  'cachorro01.jpg', 2),
(2,  'Mel',     'Cachorro', 'SRD (vira-lata)', 'Fêmea', 'Médio',   2, 'Dócil e tranquila, já é castrada e vacinada. Ideal para apartamento.',                  'disponivel', 'cachorro02.jpg', 2),
(3,  'Bolt',    'Cachorro', 'Labrador',        'Macho', 'Grande',  4, 'Muito ativo e inteligente. Precisa de espaço para gastar energia.',                     'reservado',  'cachorro03.jpg', 2),
(4,  'Luna',    'Gato',     'SRD',             'Fêmea', 'Pequeno', 1, 'Gatinha curiosa e meiga, aceita bem colo e outros gatos.',                             'disponivel', 'gato01.jpg',     2),
(5,  'Pipoca',  'Cachorro', 'Poodle',          'Fêmea', 'Pequeno', 5, 'Calma e companheira. Resgatada de maus-tratos, hoje totalmente recuperada.',           'disponivel', 'cachorro04.jpg', 2),
(6,  'Simba',   'Gato',     'SRD',             'Macho', 'Pequeno', 2, 'Gato laranja sociável, adora brincar e se dá bem com cachorros.',                      'reservado',  'gato02.jpg',     3),
(7,  'Nina',    'Cachorro', 'Pinscher',        'Fêmea', 'Pequeno', 6, 'Pequena e esperta. Prefere lares com poucas pessoas e rotina tranquila.',              'disponivel', 'cachorro05.jpg', 3),
(8,  'Rex',     'Cachorro', 'Pastor Alemão',   'Macho', 'Grande',  7, 'Adulto e obediente, já adestrado. Procura um lar com quintal.',                         'disponivel', 'cachorro06.jpg', 3),
(9,  'Mia',     'Gato',     'Siamês',          'Fêmea', 'Pequeno', 3, 'Vocal e apegada ao tutor. Castrada, vacinada e vermifugada.',                          'reservado',  'gato03.jpg',     4),
(10, 'Fred',    'Cachorro', 'Beagle',          'Macho', 'Médio',   4, 'Farejador nato e muito simpático. Gosta de passeios longos.',                          'disponivel', 'cachorro07.jpg', 4),
(11, 'Amora',   'Cachorro', 'SRD (vira-lata)', 'Fêmea', 'Médio',   1, 'Filhote cheio de energia, em fase de aprendizado de comandos básicos.',                'disponivel', 'cachorro08.jpg', 4),
(12, 'Tobias',  'Gato',     'SRD',             'Macho', 'Médio',   5, 'Gato adulto, tranquilo e independente. Ótimo para quem trabalha fora.',                'disponivel', 'gato04.jpg',     5);

/* ---------------------------------------------------------------
   Pedidos de adocao (5)
   Usuarios 7, 8, 9 e 10 fazem pedidos (a Ana faz dois). Os usuarios 11 a 16 nao fazem nenhum.
   Atencao: o sistema ainda nao tem tela para aprovar/recusar; os status
   'aprovado' e 'recusado' abaixo existem so para demonstrar os relatorios e "Meus pedidos".
   O pedido recusado (Amora) deixa o animal 'disponivel'.
   --------------------------------------------------------------- */
INSERT INTO adocao(id_adocao, mensagem_adocao, status_adocao, data_adocao, id_animal, id_usuario) VALUES
(1, 'Tenho quintal grande e já criei cachorros de porte grande. Gostaria muito de adotar o Thor.',        'pendente', '2026-11-20 14:30:00', 1, 7),
(2, 'Moro com meu marido e queremos um gatinho para fazer companhia. Podemos buscar quando for preciso.', 'pendente', '2026-11-22 09:15:00', 9, 7),
(3, 'Sempre quis um labrador. Trabalho em casa e tenho tempo para os passeios.',                          'aprovado', '2026-11-18 18:40:00', 3, 8),
(4, 'Já tenho um cachorro e o Simba conviveria bem com ele. Posso enviar fotos da casa.',                'pendente', '2026-11-25 11:05:00', 6, 9),
(5, 'Moro em apartamento pequeno, mas tenho disponibilidade para passeios diários com a Amora.',          'recusado', '2026-11-19 16:20:00', 11, 10);
