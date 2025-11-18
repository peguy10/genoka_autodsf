 <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; }
        .app-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: linear-gradient(180deg, #2d3748 0%, #1a202c 100%); color: white; padding: 20px 0; position: fixed; height: 100vh; }
        .sidebar-header { padding: 0 20px 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo { font-size: 28px; font-weight: bold; }
        .nav-menu { margin-top: 20px; }
        .nav-item { padding: 12px 20px; display: flex; align-items: center; gap: 12px; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.3s ease; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid #667eea; }
        .main-content { flex: 1; margin-left: 260px; }
        .content-area { padding: 40px; max-width: 1000px; margin: 0 auto; }
        .page-title { font-size: 32px; color: #1a202c; margin-bottom: 10px; }
        .page-subtitle { color: #666; margin-bottom: 30px; }
        .wizard-container { background: white; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
        .wizard-header { padding: 30px; border-bottom: 2px solid #f0f0f0; }
        .wizard-steps { display: flex; justify-content: space-between; position: relative; }
        .wizard-step { flex: 1; text-align: center; position: relative; }
        .step-number { width: 50px; height: 50px; border-radius: 50%; background: #e5e7eb; color: #9ca3af; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 20px; margin: 0 auto 10px; position: relative; z-index: 2; transition: all 0.3s ease; }
        .wizard-step.active .step-number { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); }
        .wizard-step.completed .step-number { background: #10b981; color: white; }
        .step-label { font-size: 14px; color: #666; font-weight: 600; }
        .wizard-step.active .step-label { color: #667eea; }
        .wizard-step.completed .step-label { color: #10b981; }
        .step-line { position: absolute; top: 25px; left: 50%; right: -50%; height: 2px; background: #e5e7eb; z-index: 1; }
        .wizard-step.completed .step-line { background: #10b981; }
        .wizard-step:last-child .step-line { display: none; }
        .wizard-body { padding: 40px; }
        .form-section { display: none; }
        .form-section.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .section-title { font-size: 24px; color: #1a202c; margin-bottom: 25px; font-weight: 600; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #333; font-weight: 600; font-size: 14px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s ease; font-family: inherit; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #667eea; }
        .radio-group { display: flex; gap: 20px; margin-top: 10px; }
        .radio-option { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .radio-option input[type="radio"] { width: 20px; height: 20px; cursor: pointer; }
        .summary-card { background: #f8f9fa; border-radius: 12px; padding: 25px; margin-bottom: 20px; border: 2px solid #e5e7eb; }
        .summary-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e0e0e0; }
        .summary-row:last-child { border-bottom: none; font-weight: bold; font-size: 18px; }
        .summary-label { color: #666; }
        .summary-value { color: #1a202c; font-weight: 600; }
        .alert { padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px; }
        .alert-success { background: #d1fae5; color: #059669; border: 1px solid #6ee7b7; }
        .alert-warning { background: #fef3c7; color: #d97706; border: 1px solid #fcd34d; }
        .alert-icon { font-size: 24px; }
        .audit-result { background: white; border: 2px solid #e5e7eb; border-radius: 12px; padding: 20px; margin-bottom: 15px; }
        .audit-result.warning { border-color: #fbbf24; }
        .audit-header { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .audit-title { font-weight: 600; color: #1a202c; }
        .audit-description { color: #666; font-size: 14px; line-height: 1.6; }
        .wizard-footer { padding: 30px 40px; background: #f8f9fa; display: flex; justify-content: space-between; border-top: 2px solid #e5e7eb; }
        .btn { padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .btn-secondary { background: white; color: #667eea; border: 2px solid #667eea; }
        .btn-secondary:hover { background: #667eea; color: white; }
        .btn-outline { background: transparent; color: #666; border: 2px solid #e0e0e0; }
        .btn-outline:hover { background: #f3f4f6; }
        .sync-btn { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; }
        .back-link { position: fixed; bottom: 20px; right: 20px; background: white; color: #667eea; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
