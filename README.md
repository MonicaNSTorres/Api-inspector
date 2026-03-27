# API Inspector

API Inspector é uma ferramenta desenvolvida em *PHP + Laravel* que analisa endpoints HTTP e gera um *diagnóstico técnico automático da qualidade da API*.

A aplicação permite testar qualquer endpoint e visualizar métricas como:

- tempo de resposta  
- tamanho da resposta  
- estrutura do JSON  
- headers da resposta  
- insights automáticos  
- *API Quality Score*

O objetivo é oferecer uma experiência semelhante a um *Lighthouse para APIs*.

---

# 🧠 O que o sistema analisa

A ferramenta executa a requisição HTTP e calcula um *score técnico* baseado em diversos fatores.

### Performance
- tempo de resposta  
- tamanho do payload  

### Estrutura
- validação de JSON  
- consistência da resposta  
- presença de paginação  

### Qualidade
- headers importantes  
- status HTTP  
- organização da resposta  

Com isso, a aplicação gera um *API Quality Score* entre *0 e 100*.

---

# 📊 Exemplo de resultado


API Quality Score: 92/100

Performance: 95
Structure: 90
Quality: 88

Insights
✔ JSON válido
✔ Tempo de resposta excelente
✔ Estrutura consistente
⚠ Falta paginação


---

# ⚙️ Funcionalidades

✔ Testar APIs com métodos HTTP  
✔ Suporte a headers customizados  
✔ Envio de body JSON  
✔ Diagnóstico automático da API  
✔ Visualização da estrutura do JSON  
✔ Histórico de análises  
✔ Reuso de análises anteriores  
✔ Score técnico da API  

---

# 🛠 Tecnologias utilizadas

- *PHP*
- *Laravel*
- *TailwindCSS*
- *Laravel HTTP Client*

---

# 📦 Como executar o projeto

Clone o repositório

bash
git clone https://github.com/seuusuario/api-inspector


Entre na pasta do projeto

bash
cd api-inspector


Instale as dependências

bash
composer install


Configure o ambiente

bash
cp .env.example .env


Gere a chave da aplicação

bash
php artisan key:generate


Execute as migrations

bash
php artisan migrate


Inicie o servidor

bash
php artisan serve


Acesse no navegador


http://localhost:8000


---

# 🔎 APIs públicas para testar

Algumas APIs ideais para testar o projeto.

### GitHub API

https://api.github.com/users/octocat


### JSONPlaceholder

https://jsonplaceholder.typicode.com/posts


### ReqRes API

https://reqres.in/api/users?page=2


### Open Meteo

https://api.open-meteo.com/v1/forecast?latitude=52.52&longitude=13.41&current_weather=true


### Dog API

https://dog.ceo/api/breeds/image/random


---

# 💡 Ideia do projeto

O objetivo deste projeto foi criar uma ferramenta que simula um *analisador de APIs*, ajudando desenvolvedores a entender rapidamente a qualidade técnica de um endpoint.

Este projeto demonstra conhecimentos em:

- desenvolvimento backend  
- arquitetura com Laravel  
- consumo de APIs externas  
- análise de respostas HTTP  
- construção de interfaces técnicas  

---