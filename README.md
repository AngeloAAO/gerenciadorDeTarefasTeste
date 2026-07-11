# Gerenciador de Tarefas

Sistema de tarefas com login, CRUD e relatório, feito em PHP.

# O que tem:

Cadastro e login com senha em bcrypt, sessão protegida por CSRF em todo formulário;
CRUD completo de tarefas com status e prioridade, data de vencimento validada no backend, listagem com paginação (10 por página, assim como foi pedido) e filtro combinando status + prioridade (achei interessante colocar);
Exclusão, feita usando o método de soft delete, onde essa tarefa não some do banco, só fica marcada com deleted_at e o motivo, que o usuário deve escrever ao excluir aquela tarefa;
Relatório mostra total por status, as 5 tarefas mais antigas em aberto(como foi pedido) e a média de tarefas concluídas por dia. A média é concluídas ÷ dias desde o cadastro da conta, calculada direto na consulta, não guardada numa tabela separada;
API JSON com GET/POST/PUT/DELETE autenticada por sessão, log de auditoria (quem fez o quê, quando, salvando o antes/depois em JSON), e todas as consultas usando prepared statement do PDO(Como havia sido pedido).

# Sobre o banco:

Fiz o dump do arquivo que foi disponibilizado e le tinha um pequeno bug, onde a trigger e a view dependiam de um usuário do cPanel de origem que, não existia, o que fazia quebrar qualquer UPDATE. Corrigi isso pra CURRENT_USER;
Também deixei um script de migração à parte, assim quem tinha o banco original rodando só ia precisa das colunas novas do soft delete.

# Deploy:

Para o deploy fiz um workflow usando GitHub Actions que, sobe os arquivos por FTP a cada push na main, e um .htaccess bloqueando acesso direto a pastas que não deveriam ser públicas.

# Rrepositório do Git:

https://github.com/AngeloAAO/gerenciadorDeTarefasTeste

# Link para Teste:

https://github.com/AngeloAAO/gerenciadorDeTarefasTeste

# Usuário para Teste:

email: angelo@teste.com senha: Senha@123

# Como criar um usuário:

Logo ao acessar o link ele já tem a opção "Não tem conta? Cadastre-se". Ao clicar em Cadastre-se para criar uma conta ele pedira Nome, E-mail, Senha e Confirmação de Senha.
Pronto Usuário criado.