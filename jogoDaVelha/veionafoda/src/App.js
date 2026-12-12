import { useState } from "react";

function calculateWinner(squares) {
  const lines = [
    [0, 1, 2], [3, 4, 5], [6, 7, 8],
    [0, 3, 6], [1, 4, 7], [2, 5, 8],
    [0, 4, 8], [2, 4, 6],
  ];

  for (const [a, b, c] of lines) {
    if (squares[a] && squares[a] === squares[b] && squares[a] === squares[c]) {
      return squares[a];
    }
  }
  return null;
}

function Square({ value, onSquareClick, isWinningSquare }) {
  return (
    <button
      className={`square${isWinningSquare ? " square-winning" : ""}`}
      onClick={onSquareClick}
      aria-label={value ? `Casa: ${value}` : "Casa vazia"}
    >
      {value}
    </button>
  );
}

function Board({ xIsNext, squares, onPlay }) {
  const winner = calculateWinner(squares);
  const winningLine = winner
    ? [
        [0, 1, 2], [3, 4, 5], [6, 7, 8],
        [0, 3, 6], [1, 4, 7], [2, 5, 8],
        [0, 4, 8], [2, 4, 6],
      ].find((line) => line.every((index) => squares[index] === winner))
    : [];
  const isDraw = !winner && squares.every(Boolean);
  let status = winner
    ? `Vencedor: ${winner}`
    : isDraw
      ? "Empate!"
      : `Próximo jogador: ${xIsNext ? "X" : "O"}`;

  function handleClick(index) {
    if (squares[index] || winner) return;
    const nextSquares = squares.slice();
    nextSquares[index] = xIsNext ? "X" : "O";
    onPlay(nextSquares);
  }

  return (
    <div className="board-wrap">
      <div className="status" aria-live="polite">{status}</div>
      <div className="board" role="group" aria-label="Tabuleiro do jogo da velha">
        {squares.map((square, index) => (
          <Square
            key={index}
            value={square}
            onSquareClick={() => handleClick(index)}
            isWinningSquare={winningLine.includes(index)}
          />
        ))}
      </div>
    </div>
  );
}

export default function App() {
  const [history, setHistory] = useState([Array(9).fill(null)]);
  const [currentMove, setCurrentMove] = useState(0);
  const xIsNext = currentMove % 2 === 0;
  const currentSquares = history[currentMove];

  function handlePlay(nextSquares) {
    const nextHistory = [...history.slice(0, currentMove + 1), nextSquares];
    setHistory(nextHistory);
    setCurrentMove(nextHistory.length - 1);
  }

  function jumpTo(nextMove) {
    setCurrentMove(nextMove);
  }

  const moves = history.map((_, move) => {
    const description = move
      ? `Ir para a jogada #${move}`
      : "Voltar ao início do jogo";
    return (
      <li key={move}>
        <button
          className={`history-button${move === currentMove ? " current" : ""}`}
          onClick={() => jumpTo(move)}
          aria-current={move === currentMove ? "step" : undefined}
        >
          {move === currentMove ? `Você está na jogada #${move}` : description}
        </button>
      </li>
    );
  });

  return (
    <main className="page">
      <header className="page-header">
        <p className="eyebrow">Dois jogadores · um tabuleiro</p>
        <h1>Jogo da velha</h1>
        <p className="subtitle">Alterne X e O. Quem formar uma linha primeiro vence.</p>
      </header>
      <section className="game" aria-label="Partida de jogo da velha">
        <Board xIsNext={xIsNext} squares={currentSquares} onPlay={handlePlay} />
        <aside className="game-info">
          <h2>Histórico</h2>
          <ol>{moves}</ol>
        </aside>
      </section>
      <footer>Feito para jogar e voltar a qualquer jogada.</footer>
    </main>
  );
}
