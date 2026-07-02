# CLAUDE.md

## Git push — fallback com PAT

O push via remote `origin` (proxy local `127.0.0.1`) pode falhar com erro 403
neste repositório. Quando isso acontecer, use o fallback com o PAT que está
na variável de ambiente `GH_PAT` (configurada nas variáveis de ambiente do
ambiente do Claude Code — nunca commitar o token em nenhum arquivo):

```bash
GIT_CONFIG_GLOBAL=/dev/null git -c http.sslCAInfo=/root/.ccr/ca-bundle.crt \
  push https://michaeldanilo97:${GH_PAT}@github.com/michaeldanilo97/claude-teste.git <branch>
```

Se `GH_PAT` não estiver definida, avise o usuário para configurá-la nas
configurações do ambiente em claude.ai/code, ou para corrigir as permissões
do GitHub App do Claude (Contents: Read and write) em
https://github.com/settings/installations.
