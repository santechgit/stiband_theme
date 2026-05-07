import "@/App.css";
import { BrowserRouter, Routes, Route } from "react-router-dom";
import ThemeLanding from "./pages/ThemeLanding";

function App() {
  return (
    <div className="App">
      <BrowserRouter>
        <Routes>
          <Route path="/" element={<ThemeLanding />} />
        </Routes>
      </BrowserRouter>
    </div>
  );
}

export default App;
