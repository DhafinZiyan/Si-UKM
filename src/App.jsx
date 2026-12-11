import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import GuestPage from './pages/GuestPage';

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<GuestPage />} />
        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </BrowserRouter>
  );
}
