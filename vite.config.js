import { defineConfig } from 'vite';
const proxy={
 '/ProjectVault/api':{target:'http://localhost'},
 '/ProjectVault/uploads':{target:'http://localhost'},
};
export default defineConfig({
 base:'/ProjectVault/dist/',
 resolve:{alias:{'react-native':'react-native-web'}},
 server:{
  proxy,
  fs:{deny:['.env','.env.*','*.{crt,pem}','**/.git/**','**/*.php','**/*.sql']},
 },
 preview:{proxy},
});
