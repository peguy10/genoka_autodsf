  <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; }
        .app-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: linear-gradient(180deg, #2d3748 0%, #1a202c 100%); color: white; padding: 20px 0; position: fixed; height: 100vh; }
        .sidebar-header { padding: 0 20px 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo { font-size: 28px; font-weight: bold; display: flex; align-items: center; gap: 10px; }
        .nav-menu { margin-top: 20px; }
        .nav-item { padding: 12px 20px; display: flex; align-items: center; gap: 12px; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.3s ease; cursor: pointer; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid #667eea; }
        .nav-item.active { background: rgba(102, 126, 234, 0.2); }
        .main-content { flex: 1; margin-left: 260px; }
        .top-bar { background: white; padding: 20px 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .content-area { padding: 40px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-title { font-size: 32px; color: #1a202c; }
        .action-bar { display: flex; gap: 15px; }
        .btn-primary { padding: 12px 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: transform 0.2s ease; }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-secondary { padding: 12px 24px; background: white; color: #667eea; border: 2px solid #667eea; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s ease; }
        .btn-secondary:hover { background: #667eea; color: white; }
        .filters-bar { background: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; gap: 15px; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .filter-group { flex: 1; }
        .filter-group label { display: block; margin-bottom: 5px; font-size: 13px; color: #666; font-weight: 600; }
        .filter-group select { width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 14px; }
        .declarations-table { background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8f9fa; }
        th { padding: 15px; text-align: left; font-weight: 600; color: #666; font-size: 14px; border-bottom: 2px solid #e0e0e0; }
        td { padding: 18px 15px; border-bottom: 1px solid #f0f0f0; }
        tr:hover { background: #f8f9fa; }
        .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
        .status-validated { background: #d1fae5; color: #059669; }
        .status-draft { background: #e5e7eb; color: #4b5563; }
        .status-submitted { background: #ddd6fe; color: #7c3aed; }
        .status-accepted { background: #d1fae5; color: #059669; }
        .status-rejected { background: #fee2e2; color: #dc2626; }
        .action-buttons { display: flex; gap: 8px; }
        .action-btn { padding: 8px 14px; background: #f3f4f6; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; color: #667eea; font-weight: 600; transition: background 0.2s ease; text-decoration: none; }
        .action-btn:hover { background: #e5e7eb; }
        .pagination { display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 30px; }
        .pagination button { padding: 10px 15px; background: white; border: 1px solid #e0e0e0; border-radius: 6px; cursor: pointer; font-weight: 600; color: #667eea; }
        .pagination button:hover { background: #f3f4f6; }
        .pagination .page-info { color: #666; font-weight: 600; }
        .back-link { position: fixed; bottom: 20px; right: 20px; background: white; color: #667eea; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
