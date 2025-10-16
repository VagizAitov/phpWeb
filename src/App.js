import logo from './logo.svg';
import './App.css';
import { useEffect } from 'react';
import axios from 'axios';

function App() {

  useEffect(() => {
    axios.get('http://localhost:3001/api').then(res => {
      console.log(res);
    }).catch(err => console.log(err));
  })

  return (
    <div>
      
    </div>
  );
}

export default App;
