<?php

$config = require __DIR__ . '/config.php';
$wechatId = htmlspecialchars($config['wechat_id'], ENT_QUOTES, 'UTF-8');
$wechatQrImage = htmlspecialchars($config['wechat_qr_image'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>澄衡财务咨询 | 企业财务增长顾问</title>
  <style>
    :root {
      --ink: #172026;
      --muted: #66747f;
      --line: #d9e0e4;
      --paper: #f7f9f8;
      --white: #ffffff;
      --green: #0e6b54;
      --green-dark: #084737;
      --gold: #b8842f;
      --blue: #214a63;
      --rose: #b65a4a;
      --shadow: 0 20px 55px rgba(18, 32, 38, 0.13);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: "Microsoft YaHei", "PingFang SC", Arial, sans-serif;
      color: var(--ink);
      background: var(--paper);
      line-height: 1.6;
    }

    img { max-width: 100%; display: block; }
    a { color: inherit; text-decoration: none; }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 20;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      padding: 16px clamp(20px, 5vw, 72px);
      background: rgba(247, 249, 248, 0.92);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(217, 224, 228, 0.8);
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 176px;
      font-weight: 800;
    }

    .brand-mark {
      width: 38px;
      height: 38px;
      display: grid;
      place-items: center;
      color: var(--white);
      background: var(--green);
      border-radius: 8px;
      font-size: 20px;
    }

    .nav {
      display: flex;
      align-items: center;
      gap: clamp(16px, 3vw, 34px);
      color: #4b5961;
      font-size: 14px;
    }

    .nav a:hover { color: var(--green); }

    .nav-cta,
    .primary-btn,
    .secondary-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 44px;
      padding: 0 18px;
      border-radius: 8px;
      font-weight: 700;
      white-space: nowrap;
    }

    .nav-cta,
    .primary-btn {
      color: var(--white);
      background: var(--green);
      box-shadow: 0 10px 24px rgba(14, 107, 84, 0.22);
    }

    .nav-cta:hover,
    .primary-btn:hover { background: var(--green-dark); }

    .secondary-btn {
      color: var(--green-dark);
      background: var(--white);
      border: 1px solid var(--line);
    }

    .hero {
      min-height: calc(100vh - 72px);
      display: grid;
      grid-template-columns: minmax(0, 1.02fr) minmax(340px, 0.78fr);
      align-items: stretch;
      background: var(--white);
    }

    .hero-copy {
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: clamp(48px, 7vw, 96px) clamp(20px, 6vw, 88px);
    }

    .eyebrow {
      width: fit-content;
      padding: 7px 10px;
      border: 1px solid rgba(184, 132, 47, 0.42);
      border-radius: 8px;
      color: #7a561f;
      background: #fff8ea;
      font-size: 13px;
      font-weight: 700;
    }

    h1 {
      max-width: 760px;
      margin: 22px 0 18px;
      font-size: clamp(42px, 6.1vw, 84px);
      line-height: 1.03;
    }

    .hero-copy p {
      max-width: 650px;
      margin: 0;
      color: var(--muted);
      font-size: clamp(17px, 1.55vw, 21px);
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      margin-top: 34px;
    }

    .hero-stats {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
      max-width: 680px;
      margin-top: 58px;
    }

    .stat {
      border-top: 2px solid var(--line);
      padding-top: 16px;
    }

    .stat strong {
      display: block;
      color: var(--green-dark);
      font-size: clamp(27px, 3vw, 42px);
      line-height: 1;
    }

    .stat span {
      display: block;
      margin-top: 8px;
      color: var(--muted);
      font-size: 14px;
    }

    .hero-visual {
      position: relative;
      min-height: 560px;
      overflow: hidden;
      background: #13242b;
    }

    .hero-visual::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        linear-gradient(180deg, rgba(19, 36, 43, 0.08), rgba(19, 36, 43, 0.68)),
        url("assets/hero-consulting-meeting.png") center / cover;
      filter: saturate(0.95);
    }

    .insight-panel {
      position: absolute;
      right: clamp(20px, 5vw, 56px);
      bottom: clamp(24px, 6vw, 72px);
      width: min(430px, calc(100% - 40px));
      padding: 24px;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.94);
      box-shadow: var(--shadow);
    }

    .panel-label {
      color: var(--muted);
      font-size: 13px;
      font-weight: 700;
    }

    .panel-value {
      margin: 10px 0 16px;
      color: var(--green-dark);
      font-size: 38px;
      font-weight: 800;
      line-height: 1;
    }

    .bars { display: grid; gap: 12px; }

    .bar-row {
      display: grid;
      grid-template-columns: 72px 1fr 42px;
      align-items: center;
      gap: 10px;
      color: #46545c;
      font-size: 13px;
    }

    .bar-track {
      height: 9px;
      overflow: hidden;
      border-radius: 99px;
      background: #e7ecef;
    }

    .bar-fill {
      height: 100%;
      border-radius: inherit;
      background: var(--green);
    }

    section {
      padding: clamp(72px, 9vw, 124px) clamp(20px, 5vw, 72px);
    }

    .section-head {
      max-width: 760px;
      margin-bottom: 34px;
    }

    .section-head h2 {
      margin: 0 0 14px;
      font-size: clamp(30px, 4vw, 54px);
      line-height: 1.12;
    }

    .section-head p {
      margin: 0;
      color: var(--muted);
      font-size: 17px;
    }

    .service-grid,
    .case-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
    }

    .service-card,
    .case-card,
    .contact-form {
      padding: 24px;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: var(--white);
      box-shadow: 0 10px 34px rgba(18, 32, 38, 0.06);
    }

    .icon {
      width: 40px;
      height: 40px;
      display: grid;
      place-items: center;
      border-radius: 8px;
      color: var(--white);
      background: var(--green);
      font-weight: 800;
    }

    .service-card h3,
    .case-card h3,
    .step h3 {
      margin: 18px 0 10px;
      font-size: 20px;
    }

    .service-card p,
    .case-card p,
    .step p {
      margin: 0;
      color: var(--muted);
      font-size: 15px;
    }

    .method {
      background: var(--white);
    }

    .method-layout {
      display: grid;
      grid-template-columns: minmax(280px, 0.8fr) minmax(0, 1.2fr);
      gap: clamp(28px, 5vw, 72px);
      align-items: center;
    }

    .method-photo {
      overflow: hidden;
      border-radius: 8px;
      box-shadow: var(--shadow);
    }

    .method-photo img {
      width: 100%;
      height: 620px;
      object-fit: cover;
    }

    .steps {
      display: grid;
      gap: 18px;
    }

    .step {
      display: grid;
      grid-template-columns: 58px 1fr;
      gap: 16px;
      padding: 20px;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: #fbfcfb;
    }

    .step-num {
      width: 48px;
      height: 48px;
      display: grid;
      place-items: center;
      border-radius: 8px;
      color: var(--green-dark);
      background: #dfeee9;
      font-weight: 800;
    }

    .case-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .case-card strong {
      display: block;
      color: var(--rose);
      font-size: 44px;
      line-height: 1;
    }

    .contact {
      display: grid;
      grid-template-columns: minmax(0, 0.92fr) minmax(320px, 0.68fr);
      gap: clamp(28px, 5vw, 72px);
      background: #eef4f2;
    }

    .contact-list {
      display: grid;
      gap: 14px;
      max-width: 560px;
    }

    .contact-item {
      display: grid;
      grid-template-columns: 48px 1fr;
      gap: 14px;
      align-items: center;
      padding: 16px;
      border: 1px solid rgba(217, 224, 228, 0.9);
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.75);
    }

    .contact-item b,
    .contact-item span { display: block; }
    .contact-item span { color: var(--muted); }

    .contact-form {
      display: grid;
      gap: 16px;
    }

    .field label {
      display: block;
      margin-bottom: 7px;
      color: #52616a;
      font-size: 13px;
      font-weight: 700;
    }

    input,
    select,
    textarea {
      width: 100%;
      border: 1px solid #ccd6db;
      border-radius: 8px;
      padding: 12px 13px;
      background: var(--white);
      color: var(--ink);
      font: inherit;
    }

    textarea {
      min-height: 122px;
      resize: vertical;
    }

    .submit-btn {
      min-height: 48px;
      border: 0;
      border-radius: 8px;
      color: var(--white);
      background: var(--green);
      font: inherit;
      font-weight: 800;
      cursor: pointer;
    }

    footer {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 12px;
      padding: 28px clamp(20px, 5vw, 72px);
      color: #6d7b83;
      background: #122026;
      font-size: 14px;
    }

    .chat-toggle {
      position: fixed;
      right: 24px;
      bottom: 24px;
      z-index: 40;
      width: 58px;
      height: 58px;
      border: 0;
      border-radius: 50%;
      background: var(--green);
      color: var(--white);
      box-shadow: 0 16px 34px rgba(14, 107, 84, 0.32);
      font-size: 24px;
      cursor: pointer;
    }

    .chat-widget {
      position: fixed;
      right: 24px;
      bottom: 96px;
      z-index: 39;
      width: min(380px, calc(100vw - 32px));
      overflow: hidden;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: var(--white);
      box-shadow: var(--shadow);
      transform: translateY(12px);
      opacity: 0;
      pointer-events: none;
      transition: .18s ease;
    }

    .chat-widget.open {
      transform: translateY(0);
      opacity: 1;
      pointer-events: auto;
    }

    .chat-head {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      padding: 16px;
      color: var(--white);
      background: var(--green-dark);
    }

    .chat-head strong,
    .chat-head span { display: block; }
    .chat-head span { color: rgba(255, 255, 255, .72); font-size: 12px; }
    .chat-close { border: 0; background: transparent; color: var(--white); font-size: 20px; cursor: pointer; }

    .chat-messages {
      height: 330px;
      overflow-y: auto;
      padding: 16px;
      background: #f8faf9;
    }

    .chat-msg {
      width: fit-content;
      max-width: 86%;
      margin-bottom: 12px;
      padding: 10px 12px;
      border-radius: 8px;
      background: #fff;
      border: 1px solid #e1e8e5;
      color: #2d3a40;
      font-size: 14px;
    }

    .chat-msg.user {
      margin-left: auto;
      background: var(--green);
      color: var(--white);
      border-color: var(--green);
    }

    .chat-qr {
      display: block;
      width: 148px;
      height: 148px;
      margin-top: 10px;
      border-radius: 6px;
      border: 1px solid #e1e8e5;
      background: #fff;
      object-fit: cover;
    }

    .chat-qr-note {
      margin-top: 6px;
      color: #5b686e;
      font-size: 12px;
      line-height: 1.5;
    }

    .chat-foot {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 10px;
      padding: 12px;
      border-top: 1px solid var(--line);
    }

    .chat-foot input {
      height: 42px;
      padding: 0 12px;
    }

    .chat-foot button {
      width: 64px;
      border: 0;
      border-radius: 8px;
      background: var(--green);
      color: var(--white);
      font: inherit;
      font-weight: 800;
      cursor: pointer;
    }

    .chat-foot button:disabled {
      opacity: .62;
      cursor: wait;
    }

    @media (max-width: 980px) {
      .topbar { align-items: flex-start; flex-direction: column; }
      .nav { width: 100%; overflow-x: auto; padding-bottom: 2px; }
      .hero,
      .method-layout,
      .contact { grid-template-columns: 1fr; }
      .hero { min-height: auto; }
      .service-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .method-photo img { height: 420px; }
    }

    @media (max-width: 640px) {
      h1 { font-size: 40px; line-height: 1.08; }
      .hero-copy { padding: 44px 18px; }
      .hero-stats,
      .service-grid,
      .case-grid { grid-template-columns: 1fr; }
      .hero-visual { min-height: 430px; }
      .insight-panel {
        right: 16px;
        bottom: 18px;
        width: calc(100% - 32px);
        padding: 18px;
      }
      .bar-row { grid-template-columns: 64px 1fr 36px; }
      section { padding-left: 18px; padding-right: 18px; }
      .chat-toggle { right: 16px; bottom: 16px; }
      .chat-widget { right: 16px; bottom: 84px; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="#top" aria-label="澄衡财务咨询首页">
      <span class="brand-mark">衡</span>
      <span>澄衡财务咨询</span>
    </a>
    <nav class="nav" aria-label="主导航">
      <a href="#services">服务</a>
      <a href="#method">方法</a>
      <a href="#cases">成果</a>
      <a href="#contact">联系</a>
      <a class="nav-cta" href="#contact">预约诊断</a>
    </nav>
  </header>

  <main id="top">
    <section class="hero" aria-label="企业财务增长顾问">
      <div class="hero-copy">
        <span class="eyebrow">面向成长型企业的财务咨询与经营改善</span>
        <h1>让现金流、利润和决策节奏重新变得清晰。</h1>
        <p>澄衡为制造、贸易、科技服务与连锁企业提供财务体系搭建、预算管控、融资准备和管理报表服务，把复杂数字翻译成可以执行的经营动作。</p>
        <div class="hero-actions">
          <a class="primary-btn" href="#contact">获取初步方案</a>
          <a class="secondary-btn" href="#services">查看服务范围</a>
        </div>
        <div class="hero-stats" aria-label="核心数据">
          <div class="stat">
            <strong>12+</strong>
            <span>行业财务模型沉淀</span>
          </div>
          <div class="stat">
            <strong>28%</strong>
            <span>平均营运资金改善</span>
          </div>
          <div class="stat">
            <strong>90天</strong>
            <span>完成管理报表上线</span>
          </div>
        </div>
      </div>
      <div class="hero-visual" aria-hidden="true">
        <div class="insight-panel">
          <div class="panel-label">本月经营健康度</div>
          <div class="panel-value">86.4</div>
          <div class="bars">
            <div class="bar-row">
              <span>现金流</span>
              <div class="bar-track"><div class="bar-fill" style="width: 88%"></div></div>
              <span>88%</span>
            </div>
            <div class="bar-row">
              <span>毛利率</span>
              <div class="bar-track"><div class="bar-fill" style="width: 76%; background: var(--gold)"></div></div>
              <span>76%</span>
            </div>
            <div class="bar-row">
              <span>周转率</span>
              <div class="bar-track"><div class="bar-fill" style="width: 81%; background: var(--blue)"></div></div>
              <span>81%</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="services" id="services">
      <div class="section-head">
        <h2>从财务合规到经营决策，一套系统接住增长压力。</h2>
        <p>服务不是单点交付，而是围绕老板、财务负责人和业务团队共同使用的数据语言展开。</p>
      </div>
      <div class="service-grid">
        <article class="service-card">
          <div class="icon">流</div>
          <h3>现金流与预算管理</h3>
          <p>搭建滚动预算、付款节奏、资金预测和预警机制，提前识别缺口与闲置资金。</p>
        </article>
        <article class="service-card">
          <div class="icon">%</div>
          <h3>利润改善诊断</h3>
          <p>拆解产品、客户、渠道和项目毛利，定位真正影响利润的价格、成本和效率问题。</p>
        </article>
        <article class="service-card">
          <div class="icon">表</div>
          <h3>管理报表体系</h3>
          <p>建立月度经营看板、部门责任报表和会议机制，让管理层用同一套数据决策。</p>
        </article>
        <article class="service-card">
          <div class="icon">融</div>
          <h3>融资与估值准备</h3>
          <p>整理财务模型、商业预测、资金用途和尽调资料，提升融资沟通的可信度与效率。</p>
        </article>
      </div>
    </section>

    <section class="method" id="method">
      <div class="method-layout">
        <div class="method-photo">
          <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=900&q=82" alt="财务顾问团队讨论企业经营数据">
        </div>
        <div>
          <div class="section-head">
            <h2>咨询过程更像一次经营系统体检。</h2>
            <p>我们先理清真实业务，再让财务工具进入日常管理，而不是只交一份厚报告。</p>
          </div>
          <div class="steps">
            <article class="step">
              <div class="step-num">01</div>
              <div>
                <h3>访谈与数据穿透</h3>
                <p>梳理业务流程、账务口径、合同回款、库存与费用结构，找出数据断点。</p>
              </div>
            </article>
            <article class="step">
              <div class="step-num">02</div>
              <div>
                <h3>模型与制度搭建</h3>
                <p>建立预算、成本、现金流、利润中心与审批规则，让制度可以被执行。</p>
              </div>
            </article>
            <article class="step">
              <div class="step-num">03</div>
              <div>
                <h3>陪跑复盘与迭代</h3>
                <p>参加月度经营会，跟踪指标变化，推动财务建议落到销售、采购和运营动作。</p>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section class="cases" id="cases">
      <div class="section-head">
        <h2>更少凭感觉拍板，更多用数据校准。</h2>
        <p>以下为过往项目中的典型改善方向，具体结果会因行业、阶段和执行强度而变化。</p>
      </div>
      <div class="case-grid">
        <article class="case-card">
          <strong>42天</strong>
          <h3>应收账款回款机制上线</h3>
          <p>为贸易企业重设信用政策与账龄追踪，管理层每周看到风险客户和催收优先级。</p>
        </article>
        <article class="case-card">
          <strong>19%</strong>
          <h3>项目毛利率改善</h3>
          <p>为工程服务企业拆分项目报价、人工工时和外包成本，重构报价底线。</p>
        </article>
        <article class="case-card">
          <strong>3套</strong>
          <h3>经营看板同步管理层</h3>
          <p>为连锁企业建立门店、区域、总部三层报表，减少跨部门会议中的口径争议。</p>
        </article>
      </div>
    </section>

    <section class="contact" id="contact">
      <div>
        <div class="section-head">
          <h2>先做一次 30 分钟财务诊断。</h2>
          <p>你可以带着现金流紧张、利润看不清、融资资料混乱或报表没人用的问题来聊。我们会在会后给出优先级建议。</p>
        </div>
        <div class="contact-list">
          <div class="contact-item">
            <span class="icon">电</span>
            <div>
              <b>电话</b>
              <span>400-816-9028</span>
            </div>
          </div>
          <div class="contact-item">
            <span class="icon">@</span>
            <div>
              <b>邮箱</b>
              <span>hello@chengheng-finance.com</span>
            </div>
          </div>
          <div class="contact-item">
            <span class="icon">微</span>
            <div>
              <b>人工微信</b>
              <span><?= $wechatId ?></span>
            </div>
          </div>
        </div>
      </div>

      <form class="contact-form">
        <div class="field">
          <label for="name">姓名</label>
          <input id="name" name="name" type="text" placeholder="请输入姓名">
        </div>
        <div class="field">
          <label for="phone">联系电话</label>
          <input id="phone" name="phone" type="tel" placeholder="请输入手机号">
        </div>
        <div class="field">
          <label for="need">咨询方向</label>
          <select id="need" name="need">
            <option>现金流与预算</option>
            <option>利润改善</option>
            <option>管理报表</option>
            <option>融资准备</option>
          </select>
        </div>
        <div class="field">
          <label for="message">当前问题</label>
          <textarea id="message" name="message" placeholder="简单描述企业阶段、收入规模或最急的问题"></textarea>
        </div>
        <button class="submit-btn" type="button">提交预约</button>
      </form>
    </section>
  </main>

  <footer>
    <span>© 2026 澄衡财务咨询有限公司</span>
    <span>财务咨询 · 预算管理 · 融资准备 · 管理报表</span>
  </footer>

  <button class="chat-toggle" type="button" aria-label="打开AI客服">问</button>
  <aside class="chat-widget" aria-label="AI客服">
    <div class="chat-head">
      <div>
        <strong>澄衡 AI客服</strong>
        <span>智能问答 + 人工顾问</span>
      </div>
      <button class="chat-close" type="button" aria-label="关闭AI客服">×</button>
    </div>
    <div class="chat-messages" id="chatMessages">
      <div class="chat-msg">你好，我可以解答工商注册、财税、现金流、报表、融资资料和预约流程等问题。复杂情况也可以加人工微信：<?= $wechatId ?>。输入“重新开始”可以开启一轮新的咨询。</div>
    </div>
    <form class="chat-foot" id="chatForm">
      <input id="chatInput" type="text" maxlength="500" placeholder="输入你的财务咨询问题" autocomplete="off">
      <button id="chatSend" type="submit">发送</button>
    </form>
  </aside>

  <script>
    const chatToggle = document.querySelector('.chat-toggle');
    const chatWidget = document.querySelector('.chat-widget');
    const chatClose = document.querySelector('.chat-close');
    const chatForm = document.querySelector('#chatForm');
    const chatInput = document.querySelector('#chatInput');
    const chatSend = document.querySelector('#chatSend');
    const chatMessages = document.querySelector('#chatMessages');

    function appendMessage(text, type = 'bot') {
      const message = document.createElement('div');
      message.className = `chat-msg ${type === 'user' ? 'user' : ''}`;
      message.textContent = text;
      chatMessages.appendChild(message);
      chatMessages.scrollTop = chatMessages.scrollHeight;
      return message;
    }

    function appendWechatQr(message, qrImage) {
      if (!qrImage) return;

      const image = document.createElement('img');
      const note = document.createElement('div');
      image.className = 'chat-qr';
      image.src = qrImage;
      image.alt = '客服微信二维码';
      image.loading = 'lazy';
      note.className = 'chat-qr-note';
      note.textContent = '扫码添加客服微信，沟通会更快。';
      image.addEventListener('error', () => {
        image.remove();
        note.remove();
      });
      message.appendChild(image);
      message.appendChild(note);
    }

    chatToggle.addEventListener('click', () => {
      chatWidget.classList.add('open');
      chatInput.focus();
    });

    chatClose.addEventListener('click', () => {
      chatWidget.classList.remove('open');
    });

    chatForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      const text = chatInput.value.trim();
      if (!text) return;

      appendMessage(text, 'user');
      chatInput.value = '';
      chatSend.disabled = true;
      const loading = appendMessage('正在整理回答...');

      try {
        const response = await fetch('api/chat.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ message: text })
        });
        const data = await response.json();
        loading.textContent = data.answer || data.error || '暂时没有获取到回答，请稍后再试。';
        appendWechatQr(loading, data.wechat_qr_image);
      } catch (error) {
        loading.textContent = '客服接口暂时不可用，请稍后再试，或直接添加人工微信：<?= $wechatId ?>。';
        appendWechatQr(loading, '<?= $wechatQrImage ?>');
      } finally {
        chatSend.disabled = false;
        chatInput.focus();
      }
    });
  </script>
</body>
</html>
