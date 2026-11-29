import React from 'react';

export const GestoronSignature: React.FC = () => {
  return (
    <div className="gestoron-footer-wrapper w-full bg-amber-400 border-t-2 border-amber-500/80 py-4 shadow-inner">
      <style>{`
        .gestoron-footer-wrapper * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
        }

        .gestoron-footer-link {
          display: inline-block;
          text-decoration: none;
          background: transparent;
          outline: none;
          transition: transform 0.2s ease, opacity 0.2s;
          border-radius: 32px;
          padding: 0.25rem 0.75rem;
        }

        .gestoron-footer {
          background: transparent;
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          gap: 0.4rem;
          width: 100%;
          font-family: 'Segoe UI', system-ui, -apple-system, 'Roboto', sans-serif;
          text-align: center;
          transition: all 0.2s ease;
        }

        .gestoron-top-area {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          gap: 0.6rem;
          background: rgba(255, 255, 255, 0.4);
          border: 1px solid rgba(245, 158, 11, 0.6);
          border-radius: 48px;
          padding: 0.35rem 0.9rem;
          transition: all 0.2s ease;
          cursor: pointer;
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .gestoron-top-area:hover {
          background: rgba(255, 255, 255, 0.85);
          box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
        }

        .gestoron-icon {
          display: flex;
          align-items: center;
          justify-content: center;
          height: 38px;
          width: auto;
          transition: filter 0.2s ease, transform 0.2s ease;
        }

        .gestoron-icon img {
          height: 100%;
          width: auto;
          display: block;
          object-fit: contain;
          pointer-events: none;
          filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.15));
        }

        .gestoron-dynamic-text {
          display: inline-block;
          white-space: nowrap;
          overflow: hidden;
          width: 0;
          font-weight: 800;
          font-size: 1.05rem;
          vertical-align: middle;
          background: transparent;
          color: #b91c1c;
          border-right: 2px solid #b91c1c;
          transition: width 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
          letter-spacing: -0.2px;
        }

        @keyframes typingGesture {
          from { width: 0; }
          to { width: 8ch; }
        }

        .gestoron-top-area:hover .gestoron-dynamic-text {
          animation: typingGesture 0.9s steps(8) forwards;
          width: 8ch;
          border-right-color: transparent;
          transition: none;
        }

        .gestoron-dynamic-text {
          border-right-color: #b91c1c;
        }

        .gestoron-static-text {
          display: block;
          font-size: 0.8rem;
          font-weight: 700;
          color: #0f172a;
          background: transparent;
          letter-spacing: 0.3px;
          line-height: 1.4;
          text-shadow: 0 0.5px 1px rgba(255, 255, 255, 0.4);
        }

        .gestoron-footer-link:hover {
          transform: translateY(-2px);
        }

        .gestoron-footer-link:hover .gestoron-icon img {
          filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.2));
          transform: scale(1.04);
        }

        @media (max-width: 550px) {
          .gestoron-icon {
            height: 32px;
          }
          .gestoron-dynamic-text {
            font-size: 0.9rem;
          }
          .gestoron-static-text {
            font-size: 0.72rem;
          }
        }
      `}</style>

      <div style={{ maxWidth: '100%', margin: '0 auto', textAlign: 'center' }}>
        <a 
          href="https://gestoron.com.br/" 
          className="gestoron-footer-link" 
          target="_blank" 
          rel="noopener noreferrer" 
          title="Gestoron - Agência Digital"
        >
          <div className="gestoron-footer">
            <div className="gestoron-top-area">
              <div className="gestoron-icon">
                <img 
                  src="https://gestoron.com.br/wp-content/uploads/2026/05/WhatsApp_Image_2025-09-17_at_09.39.14-removebg-preview-e1758132548693.png" 
                  alt="Ícone Gestoron" 
                  loading="lazy"
                />
              </div>
              <span className="gestoron-dynamic-text">Gestoron</span>
            </div>
            <span className="gestoron-static-text">Desenvolvido e hospedado por</span>
          </div>
        </a>
      </div>
    </div>
  );
};
