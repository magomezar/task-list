FROM node:20.19.0-slim
# node:18-alpine - Imagen anterior
WORKDIR /app

COPY package.json package-lock.json ./

RUN npm install -g @angular/cli \
    && npm install

COPY . .

EXPOSE 4200

CMD ["npm", "start"]
